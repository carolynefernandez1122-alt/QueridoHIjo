<?php

namespace App\Controller;

use App\Entity\Family;
use App\Entity\Payment;
use App\Entity\WorkSchedule;
use App\Service\StripeService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
class PaymentController extends AbstractController
{
    public function __construct(
        private StripeService $stripeService,
        private EntityManagerInterface $entityManager
    ) {
    }

    /**
     * Créer une session de paiement Stripe
     */
    #[Route('/api/payment/create-checkout-session', name: 'api_payment_create_checkout', methods: ['POST'])]
    public function createCheckoutSession(Request $request): JsonResponse
    {
        $logFile = __DIR__ . '/../../var/log/payment_debug.log';

        try {
            file_put_contents($logFile, "=== DEBUT ===\n", FILE_APPEND);

            $user = $this->getUser();
            file_put_contents($logFile, "User: " . ($user ? get_class($user) : 'null') . "\n", FILE_APPEND);

            if (!$user instanceof Family) {
                return new JsonResponse(['error' => 'Acceso denegado'], 403);
            }

            $data = json_decode($request->getContent(), true);
            file_put_contents($logFile, "Data: " . json_encode($data) . "\n", FILE_APPEND);

            if (!isset($data['workScheduleId'])) {
                return new JsonResponse(['error' => 'Work schedule ID requerido'], 400);
            }

            $workSchedule = $this->entityManager->getRepository(WorkSchedule::class)->find($data['workScheduleId']);
            file_put_contents($logFile, "WorkSchedule found: " . ($workSchedule ? 'yes' : 'no') . "\n", FILE_APPEND);

            if (!$workSchedule || $workSchedule->getFamily()->getId() !== $user->getId()) {
                return new JsonResponse(['error' => 'Planning no encontrado'], 404);
            }

            if ($workSchedule->getStatus() !== 'confirmed') {
                return new JsonResponse(['error' => 'Solo se pueden pagar plannings confirmados'], 400);
            }

            $caregiver = $workSchedule->getCaregiver();

            $totalHours = $this->calculateTotalHours($workSchedule->getSchedule(), $workSchedule->getStartDate());
            file_put_contents($logFile, "Total hours: $totalHours\n", FILE_APPEND);

            $hourlyRateWithCommission = (float)$caregiver->getHourlyRateWithCommission();
            $totalAmount = $hourlyRateWithCommission * $totalHours;
            file_put_contents($logFile, "Total amount: $totalAmount\n", FILE_APPEND);

            $hourlyRateBase = (float)$caregiver->getHourlyRate();
            $platformCommission = ($hourlyRateBase * $totalHours) * 0.10;
            $caregiverAmount = $totalAmount - $platformCommission;

            file_put_contents($logFile, "Creating Stripe session...\n", FILE_APPEND);
            $session = $this->stripeService->createCheckoutSession(
                $totalAmount,
                sprintf(
                    'Pago por %d horas de cuidado - %s',
                    $totalHours,
                    $caregiver->getFullName()
                ),
                [
                    'family_id' => $user->getId(),
                    'caregiver_id' => $caregiver->getId(),
                    'work_schedule_id' => $workSchedule->getId(),
                    'total_hours' => $totalHours,
                ]
            );

            file_put_contents($logFile, "Stripe session created: " . $session->id . "\n", FILE_APPEND);

            $payment = new Payment();
            $payment->setFamily($user);
            $payment->setCaregiver($caregiver);
            $payment->setWorkSchedule($workSchedule);
            $payment->setStripeSessionId($session->id);
            $payment->setAmount((string)$totalAmount);
            $payment->setPlatformCommission((string)$platformCommission);
            $payment->setCaregiverAmount((string)$caregiverAmount);
            $payment->setStatus('pending');
            $payment->setDescription(sprintf(
                'Pago por %d horas de cuidado - %s',
                $totalHours,
                $caregiver->getFullName()
            ));
            $payment->setMetadata([
                'total_hours' => $totalHours,
                'hourly_rate' => $hourlyRateWithCommission,
            ]);

            $this->entityManager->persist($payment);
            $this->entityManager->flush();

            file_put_contents($logFile, "Payment saved to DB\n", FILE_APPEND);
            file_put_contents($logFile, "=== SUCCESS ===\n", FILE_APPEND);

            return new JsonResponse([
                'sessionId' => $session->id,
                'publicKey' => $this->stripeService->getPublicKey(),
            ]);
        } catch (\Throwable $e) {
            file_put_contents($logFile, "=== ERROR ===\n", FILE_APPEND);
            file_put_contents($logFile, "Message: " . $e->getMessage() . "\n", FILE_APPEND);
            file_put_contents($logFile, "Type: " . get_class($e) . "\n", FILE_APPEND);
            file_put_contents($logFile, "File: " . $e->getFile() . ":" . $e->getLine() . "\n", FILE_APPEND);
            file_put_contents($logFile, "Trace: " . $e->getTraceAsString() . "\n", FILE_APPEND);
            return new JsonResponse(['error' => $e->getMessage()], 500);
        }
    }

    #[Route('/paiement/success', name: 'app_payment_success')]
    public function success(Request $request): Response
    {
        $sessionId = $request->query->get('session_id');

        if (!$sessionId) {
            return $this->redirectToRoute('app_family_dashboard');
        }

        try {
            $session = $this->stripeService->retrieveSession($sessionId);
            $payment = $this->entityManager->getRepository(Payment::class)
                ->findOneBy(['stripeSessionId' => $sessionId]);

            if ($payment && $payment->getStatus() === 'pending') {
                $payment->setStatus('completed');
                $payment->setStripePaymentIntentId($session->payment_intent);
                $payment->setCompletedAt(new \DateTime());
                $this->entityManager->flush();
            }

            return $this->render('payment/success.html.twig', [
                'payment' => $payment,
                'session' => $session,
            ]);
        } catch (\Exception $e) {
            $this->addFlash('error', 'Error al recuperar la información del pago');
            return $this->redirectToRoute('app_family_dashboard');
        }
    }

    #[Route('/paiement/cancel', name: 'app_payment_cancel')]
    public function cancel(): Response
    {
        $this->addFlash('warning', 'El pago fue cancelado');
        return $this->redirectToRoute('app_family_dashboard');
    }

    private function calculateTotalHours(array $schedule, ?\DateTimeInterface $startDate = null): float
    {
        $totalMinutes = 0;

        if (!isset($schedule['weekly'])) {
            return 0;
        }

        // Map des jours en anglais vers français pour comparaison
        $dayMap = [
            'monday' => 1,    // Lundi
            'tuesday' => 2,   // Mardi
            'wednesday' => 3, // Mercredi
            'thursday' => 4,  // Jeudi
            'friday' => 5,    // Vendredi
            'saturday' => 6,  // Samedi
            'sunday' => 7,    // Dimanche
        ];

        // Si le startDate n'est pas un lundi (1), la première semaine est tronquée
        $startDayOfWeek = null;
        if ($startDate) {
            $startDayOfWeek = (int)$startDate->format('N'); // 1-7 (1=lundi, 7=dimanche)
        }

        foreach ($schedule['weekly'] as $day => $slots) {
            // Si on a un startDate qui n'est pas un lundi, ne compter que les jours >= startDate
            if ($startDayOfWeek !== null && $startDayOfWeek > 1) {
                $currentDayNumber = $dayMap[$day] ?? 0;

                // Ne pas compter les jours avant le jour de début
                if ($currentDayNumber < $startDayOfWeek) {
                    continue;
                }
            }

            foreach ($slots as $slot) {
                if (isset($slot['startTime']) && isset($slot['endTime'])) {
                    $start = \DateTime::createFromFormat('H:i', $slot['startTime']);
                    $end = \DateTime::createFromFormat('H:i', $slot['endTime']);

                    if ($start && $end) {
                        $diff = $end->diff($start);
                        $totalMinutes += ($diff->h * 60) + $diff->i;
                    }
                }
            }
        }

        return $totalMinutes / 60;
    }
}
