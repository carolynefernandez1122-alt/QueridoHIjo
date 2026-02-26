<?php

namespace App\Controller;

use App\Entity\Caregiver;
use App\Service\ConfigService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
class CaregiverDashboardController extends AbstractController
{
    public function __construct(
        private ConfigService $configService
    ) {
    }
    #[Route('/cuidador/dashboard', name: 'app_caregiver_dashboard')]
    public function index(EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();

        // Vérifier que l'utilisateur est bien un cuidador
        if (!$user instanceof Caregiver) {
            $this->addFlash('error', 'Acceso denegado. Esta área es solo para cuidadores.');
            return $this->redirectToRoute('app_home');
        }

        // Calcul du profil completé
        $profileCompletion = $this->calculateProfileCompletion($user);

        // Actions nécessaires
        $pendingActions = $this->getPendingActions($user);

        // Obtener propuestas de planning pendientes
        $pendingRequests = $entityManager->getRepository(\App\Entity\WorkSchedule::class)
            ->createQueryBuilder('ws')
            ->where('ws.caregiver = :caregiver')
            ->andWhere('ws.status IN (:statuses)')
            ->setParameter('caregiver', $user)
            ->setParameter('statuses', ['proposed', 'modified'])
            ->orderBy('ws.createdAt', 'DESC')
            ->getQuery()
            ->getResult();

        // Obtener plannings confirmados activos
        $confirmedSchedules = $entityManager->getRepository(\App\Entity\WorkSchedule::class)
            ->createQueryBuilder('ws')
            ->where('ws.caregiver = :caregiver')
            ->andWhere('ws.status = :status')
            ->setParameter('caregiver', $user)
            ->setParameter('status', 'confirmed')
            ->orderBy('ws.createdAt', 'DESC')
            ->getQuery()
            ->getResult();

        // Obtenir le nombre de messages non lus
        $unreadMessages = $entityManager->getRepository(\App\Entity\Message::class)
            ->createQueryBuilder('m')
            ->select('COUNT(m.id)')
            ->where('m.receiver = :user')
            ->andWhere('m.isRead = :isRead')
            ->setParameter('user', $user)
            ->setParameter('isRead', false)
            ->getQuery()
            ->getSingleScalarResult();

        // Obtener valoraciones del cuidador
        $reviewRepo = $entityManager->getRepository(\App\Entity\Review::class);
        $averageRating = $reviewRepo->getAverageRating($user);
        $reviewCount = $reviewRepo->getReviewCount($user);

        // Obtener trabajos finalizados
        $completedServices = $entityManager->getRepository(\App\Entity\WorkSchedule::class)
            ->createQueryBuilder('ws')
            ->select('COUNT(ws.id)')
            ->where('ws.caregiver = :caregiver')
            ->andWhere('ws.status = :status')
            ->setParameter('caregiver', $user)
            ->setParameter('status', 'ended')
            ->getQuery()
            ->getSingleScalarResult();

        // Calcular horas y ganancias de este mes
        $now = new \DateTime();
        $firstDayOfMonth = new \DateTime($now->format('Y-m-01'));
        $lastDayOfMonth = new \DateTime($now->format('Y-m-t'));
        $daysInMonth = (int) $now->format('t');

        $hoursThisMonth = 0;
        $earningsThisMonth = 0;

        foreach ($confirmedSchedules as $schedule) {
            $startDate = $schedule->getStartDate();

            // Solo contar si el planning empezó antes del fin del mes
            if ($startDate && $startDate <= $lastDayOfMonth) {
                // Calcular horas semanales
                $weeklyHours = 0;
                $scheduleData = $schedule->getSchedule();

                if (isset($scheduleData['weekly']) && is_array($scheduleData['weekly'])) {
                    foreach ($scheduleData['weekly'] as $day => $slots) {
                        if (is_array($slots)) {
                            foreach ($slots as $slot) {
                                // Cada slot puede ser un string (formato antiguo) o un array con startTime/endTime
                                if (is_array($slot) && isset($slot['startTime']) && isset($slot['endTime'])) {
                                    // Calcular duración en horas
                                    $start = new \DateTime($slot['startTime']);
                                    $end = new \DateTime($slot['endTime']);
                                    $duration = ($end->getTimestamp() - $start->getTimestamp()) / 3600;
                                    $weeklyHours += $duration;
                                } else {
                                    // Formato antiguo: cada slot = 1 hora
                                    $weeklyHours += 1;
                                }
                            }
                        }
                    }
                }

                // Calcular cuántos días del mes ha estado activo este planning
                $effectiveStartDate = max($startDate, $firstDayOfMonth);
                $effectiveEndDate = $lastDayOfMonth;

                $interval = $effectiveStartDate->diff($effectiveEndDate);
                $daysActive = $interval->days + 1; // +1 para incluir el día actual

                // Si empezó este mes, solo contar desde que empezó
                if ($startDate >= $firstDayOfMonth) {
                    $daysActive = min($daysActive, $daysInMonth - (int)$startDate->format('d') + 1);
                } else {
                    $daysActive = min($daysActive, $daysInMonth);
                }

                // Calcular horas del mes (aproximación: horas semanales * semanas del mes)
                $weeksInPeriod = $daysActive / 7;
                $monthHours = $weeklyHours * $weeksInPeriod;

                $hoursThisMonth += $monthHours;

                // Calcular ingresos (horas * tarifa por hora)
                if ($user->getHourlyRate()) {
                    $earningsThisMonth += $monthHours * $user->getHourlyRate();
                }
            }
        }

        $services = $this->configService->getServices();

        return $this->render('caregiver/dashboard.html.twig', [
            'caregiver' => $user,
            'profileCompletion' => $profileCompletion,
            'pendingActions' => $pendingActions,
            'pendingRequests' => $pendingRequests,
            'confirmedSchedules' => $confirmedSchedules,
            'availableServices' => $services,
            'currentPage' => 'dashboard',
            'stats' => [
                'confirmed_schedules' => count($confirmedSchedules),
                'pending_requests' => count($pendingRequests),
                'unread_messages' => $unreadMessages,
                'hours_this_month' => round($hoursThisMonth, 1),
                'earnings_this_month' => round($earningsThisMonth, 2),
                'average_rating' => $averageRating ?? 0,
                'review_count' => $reviewCount,
                'completed_services' => $completedServices,
            ]
        ]);
    }

    #[Route('/cuidador/dashboard/perfil', name: 'app_caregiver_profile')]
    public function profile(EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();

        if (!$user instanceof Caregiver) {
            return $this->redirectToRoute('app_home');
        }

        $profileCompletion = $this->calculateProfileCompletion($user);
        $pendingActions = $this->getPendingActions($user);

        // Obtener plannings recientes
        $recentSchedules = $entityManager->getRepository(\App\Entity\WorkSchedule::class)
            ->findBy(['caregiver' => $user], ['createdAt' => 'DESC'], 10);

        $services = $this->configService->getServices();

        return $this->render('caregiver/profile.html.twig', [
            'caregiver' => $user,
            'profileCompletion' => $profileCompletion,
            'pendingActions' => $pendingActions,
            'recentSchedules' => $recentSchedules,
            'availableServices' => $services,
            'currentPage' => 'profile'
        ]);
    }

    #[Route('/cuidador/dashboard/disponibilidad', name: 'app_caregiver_availability')]
    public function availability(EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();

        if (!$user instanceof Caregiver) {
            return $this->redirectToRoute('app_home');
        }

        return $this->render('caregiver/availability.html.twig', [
            'caregiver' => $user,
            'weeklyMeetings' => [], // No se necesitan aquí pero el script lo requiere
            'currentPage' => 'availability'
        ]);
    }

    #[Route('/cuidador/dashboard/reservas', name: 'app_caregiver_bookings')]
    public function bookings(EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();

        if (!$user instanceof Caregiver) {
            return $this->redirectToRoute('app_home');
        }

        // Obtener propuestas pendientes (con WorkSchedule status='proposed' o 'modified')
        $pendingProposals = $entityManager->getRepository(\App\Entity\WorkSchedule::class)
            ->createQueryBuilder('ws')
            ->where('ws.caregiver = :caregiver')
            ->andWhere('ws.status IN (:statuses)')
            ->setParameter('caregiver', $user)
            ->setParameter('statuses', ['proposed', 'modified'])
            ->orderBy('ws.createdAt', 'DESC')
            ->getQuery()
            ->getResult();

        // Obtener todos los plannings semanales confirmados
        $confirmedSchedules = $entityManager->getRepository(\App\Entity\WorkSchedule::class)
            ->createQueryBuilder('ws')
            ->where('ws.caregiver = :caregiver')
            ->andWhere('ws.status = :status')
            ->setParameter('caregiver', $user)
            ->setParameter('status', 'confirmed')
            ->orderBy('ws.startDate', 'DESC')
            ->getQuery()
            ->getResult();

        return $this->render('caregiver/bookings.html.twig', [
            'caregiver' => $user,
            'pendingProposals' => $pendingProposals,
            'confirmedSchedules' => $confirmedSchedules,
            'currentPage' => 'bookings'
        ]);
    }

    #[Route('/api/caregiver/proposal/{id}/accept', name: 'api_caregiver_accept_proposal', methods: ['POST'])]
    public function acceptProposal(
        int $id,
        EntityManagerInterface $entityManager,
        \App\Service\StripePaymentService $stripePaymentService,
        \App\Service\EmailService $emailService,
        \Psr\Log\LoggerInterface $logger
    ): JsonResponse
    {
        $user = $this->getUser();
        if (!$user instanceof Caregiver) {
            return new JsonResponse(['error' => 'No autorizado'], 403);
        }

        $workSchedule = $entityManager->getRepository(\App\Entity\WorkSchedule::class)->find($id);
        if (!$workSchedule) {
            return new JsonResponse(['error' => 'Propuesta no encontrada'], 404);
        }

        // Verificar que es para este cuidador
        if ($workSchedule->getCaregiver()->getId() !== $user->getId()) {
            return new JsonResponse(['error' => 'No autorizado'], 403);
        }

        // Cambiar status a confirmed
        $workSchedule->setStatus('confirmed');
        $workSchedule->setUpdatedAt(new \DateTime());
        $workSchedule->addHistoryEntry('accepted', 'caregiver', 'Propuesta aceptada por el cuidador');

        $entityManager->flush();

        // Si es trabajo interno (live-in), enviar email con link de pago Stripe
        $logger->info('=== DEBUG WORK_SCHEDULE ACCEPT (CaregiverDashboard) ===');
        $logger->info('WorkSchedule ID: ' . $workSchedule->getId());
        $logger->info('WorkMode: ' . $workSchedule->getWorkMode());
        $logger->info('AgreedRate: ' . $workSchedule->getAgreedRate());

        if ($workSchedule->getWorkMode() === 'live-in') {
            $logger->info('=== ENTRÓ EN LIVE-IN ===');
            try {
                $logger->info('Generando link de pago Stripe...');

                // Calcular tarifa (10% del salario mensual)
                $agreedRate = (float) $workSchedule->getAgreedRate();
                $serviceFee = $agreedRate * 0.1;
                $logger->info('Tarifa calculada: ' . $serviceFee . ' EUR (10% de ' . $agreedRate . ')');

                // Generar sesión de pago Stripe
                $session = $stripePaymentService->generateLiveInPaymentLink($workSchedule);
                $logger->info('Link de pago generado: ' . $session->url);
                $logger->info('Stripe Session ID: ' . $session->id);

                // Guardar información de pago en el WorkSchedule
                $workSchedule->setStripeSessionId($session->id);
                $workSchedule->setServiceFeeAmount((string) $serviceFee);
                $workSchedule->setPaymentStatus('pending');
                $entityManager->flush();
                $logger->info('Información de pago guardada en BD');

                $logger->info('Enviando email a: ' . $workSchedule->getFamily()->getEmail());
                // Enviar email a la familia con el link de pago
                $emailService->sendEmail(
                    recipientEmail: $workSchedule->getFamily()->getEmail(),
                    recipientName: $workSchedule->getFamily()->getFullName(),
                    subject: '💳 Pago único requerido - Trabajo confirmado con ' . $workSchedule->getCaregiver()->getFullName(),
                    template: 'emails/live_in_payment_request.html.twig',
                    context: [
                        'family' => $workSchedule->getFamily(),
                        'caregiver' => $workSchedule->getCaregiver(),
                        'workSchedule' => $workSchedule,
                        'paymentLink' => $session->url,
                        'agreedRate' => $agreedRate,
                        'serviceFee' => $serviceFee,
                        'caregiverMessage' => 'Propuesta aceptada por el cuidador',
                        'senderEmail' => $_ENV['BREVO_SENDER_EMAIL'] ?? 'contact@queridohijo.es',
                    ]
                );
                $logger->info('Email enviado exitosamente!');
            } catch (\Exception $e) {
                // Log del error pero no fallar la aceptación
                // El planning ya está confirmado, el pago es un paso adicional
                $logger->error('=== ERROR generando link de pago ===');
                $logger->error('Message: ' . $e->getMessage());
                $logger->error('File: ' . $e->getFile() . ':' . $e->getLine());
                $logger->error('Trace: ' . $e->getTraceAsString());
            }
        } else {
            $logger->info('NO ES LIVE-IN, es: ' . $workSchedule->getWorkMode());

            // Para trabajo hourly, enviar email de confirmación a la familia
            try {
                $logger->info('Enviando email de confirmación a la familia...');

                // Calcular horas totales
                $totalHours = 0;
                if ($workSchedule->getSchedule()) {
                    foreach ($workSchedule->getSchedule() as $day => $slots) {
                        if (is_array($slots)) {
                            foreach ($slots as $slot) {
                                if (isset($slot['start']) && isset($slot['end'])) {
                                    $start = \DateTime::createFromFormat('H:i', $slot['start']);
                                    $end = \DateTime::createFromFormat('H:i', $slot['end']);
                                    if ($start && $end) {
                                        $diff = $end->getTimestamp() - $start->getTimestamp();
                                        $totalHours += $diff / 3600;
                                    }
                                }
                            }
                        }
                    }
                    $totalHours = round($totalHours, 1);
                }

                $emailService->sendEmail(
                    recipientEmail: $workSchedule->getFamily()->getEmail(),
                    recipientName: $workSchedule->getFamily()->getFullName(),
                    subject: '✅ Propuesta aceptada - QueridoHijo',
                    template: 'emails/proposal_accepted.html.twig',
                    context: [
                        'family' => $workSchedule->getFamily(),
                        'caregiver' => $workSchedule->getCaregiver(),
                        'workSchedule' => $workSchedule,
                        'totalHours' => $totalHours,
                        'dashboardUrl' => $this->generateUrl('app_schedule_confirmed', ['workScheduleId' => $workSchedule->getId()], \Symfony\Component\Routing\Generator\UrlGeneratorInterface::ABSOLUTE_URL),
                    ]
                );

                $logger->info('Email de confirmación enviado exitosamente a: ' . $workSchedule->getFamily()->getEmail());
            } catch (\Exception $e) {
                // Log error pero no fallar la aceptación
                $logger->error('Error enviando email de confirmación: ' . $e->getMessage());
            }
        }

        return new JsonResponse(['success' => true, 'message' => 'Propuesta aceptada']);
    }

    #[Route('/api/caregiver/proposal/{id}/reject', name: 'api_caregiver_reject_proposal', methods: ['POST'])]
    public function rejectProposal(int $id, Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $user = $this->getUser();
        if (!$user instanceof Caregiver) {
            return new JsonResponse(['error' => 'No autorizado'], 403);
        }

        $workSchedule = $entityManager->getRepository(\App\Entity\WorkSchedule::class)->find($id);
        if (!$workSchedule) {
            return new JsonResponse(['error' => 'Propuesta no encontrada'], 404);
        }

        // Verificar que es para este cuidador
        if ($workSchedule->getCaregiver()->getId() !== $user->getId()) {
            return new JsonResponse(['error' => 'No autorizado'], 403);
        }

        $data = json_decode($request->getContent(), true);
        $reason = $data['reason'] ?? 'Sin motivo especificado';

        // Cambiar status a rejected
        $workSchedule->setStatus('rejected');
        $workSchedule->setUpdatedAt(new \DateTime());
        $workSchedule->addHistoryEntry('rejected', 'caregiver', $reason);
        $workSchedule->setCaregiverMessage($reason);

        $entityManager->flush();

        return new JsonResponse(['success' => true, 'message' => 'Propuesta rechazada']);
    }

    #[Route('/cuidador/dashboard/certificaciones', name: 'app_caregiver_certifications')]
    public function certifications(EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();

        if (!$user instanceof Caregiver) {
            return $this->redirectToRoute('app_home');
        }

        return $this->render('caregiver/certifications.html.twig', [
            'caregiver' => $user,
            'currentPage' => 'certifications'
        ]);
    }

    #[Route('/cuidador/dashboard/seguro', name: 'app_caregiver_insurance')]
    public function insurance(EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();

        if (!$user instanceof Caregiver) {
            return $this->redirectToRoute('app_home');
        }

        return $this->render('caregiver/insurance.html.twig', [
            'caregiver' => $user,
            'currentPage' => 'insurance'
        ]);
    }

    #[Route('/cuidador/dashboard/identidad', name: 'app_caregiver_identity')]
    public function identity(EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();

        if (!$user instanceof Caregiver) {
            return $this->redirectToRoute('app_home');
        }

        return $this->render('caregiver/identity.html.twig', [
            'caregiver' => $user,
            'currentPage' => 'identity'
        ]);
    }

    #[Route('/cuidador/dashboard/ajustes', name: 'app_caregiver_settings')]
    public function settings(EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();

        if (!$user instanceof Caregiver) {
            return $this->redirectToRoute('app_home');
        }

        return $this->render('caregiver/settings.html.twig', [
            'caregiver' => $user,
            'weeklyMeetings' => [],
            'currentPage' => 'settings'
        ]);
    }

    #[Route('/cuidador/dashboard/familias', name: 'app_caregiver_families')]
    public function families(EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();

        if (!$user instanceof Caregiver) {
            return $this->redirectToRoute('app_home');
        }

        // Obtener todos los plannings confirmados con este cuidador
        $confirmedSchedules = $entityManager->getRepository(\App\Entity\WorkSchedule::class)
            ->createQueryBuilder('ws')
            ->where('ws.caregiver = :caregiver')
            ->andWhere('ws.status = :status')
            ->setParameter('caregiver', $user)
            ->setParameter('status', 'confirmed')
            ->orderBy('ws.createdAt', 'DESC')
            ->getQuery()
            ->getResult();

        // Pour chaque planning confirmé, vérifier s'il y a une nouvelle proposition en attente
        $pendingSchedules = [];
        $unviewedChanges = [];
        foreach ($confirmedSchedules as $schedule) {
            // Chercher s'il y a un nouveau WorkSchedule proposed/modified pour la même famille
            $pendingSchedule = $entityManager->getRepository(\App\Entity\WorkSchedule::class)
                ->createQueryBuilder('ws')
                ->where('ws.caregiver = :caregiver')
                ->andWhere('ws.family = :family')
                ->andWhere('ws.status IN (:statuses)')
                ->andWhere('ws.id != :currentId')
                ->setParameter('caregiver', $user)
                ->setParameter('family', $schedule->getFamily())
                ->setParameter('statuses', ['proposed', 'modified'])
                ->setParameter('currentId', $schedule->getId())
                ->setMaxResults(1)
                ->getQuery()
                ->getOneOrNullResult();

            if ($pendingSchedule) {
                $pendingSchedules[$schedule->getId()] = true;
                if ($pendingSchedule->hasUnviewedChanges()) {
                    $unviewedChanges[$schedule->getId()] = true;
                }
            }
        }

        // Obtener información de pago para cada WorkSchedule confirmado
        $workScheduleIds = array_map(fn($ws) => $ws->getId(), $confirmedSchedules);
        $payments = [];

        if (!empty($workScheduleIds)) {
            $paymentsData = $entityManager->getRepository(\App\Entity\Payment::class)
                ->createQueryBuilder('p')
                ->where('p.workSchedule IN (:workScheduleIds)')
                ->andWhere('p.status IN (:statuses)')
                ->setParameter('workScheduleIds', $workScheduleIds)
                ->setParameter('statuses', ['pending', 'completed'])
                ->getQuery()
                ->getResult();

            // Crear un mapa de workScheduleId => payment
            foreach ($paymentsData as $payment) {
                if ($payment->getWorkSchedule()) {
                    $payments[$payment->getWorkSchedule()->getId()] = $payment;
                }
            }
        }

        return $this->render('caregiver/families.html.twig', [
            'caregiver' => $user,
            'confirmedSchedules' => $confirmedSchedules,
            'pendingSchedules' => $pendingSchedules,
            'unviewedChanges' => $unviewedChanges,
            'payments' => $payments,
            'currentPage' => 'families'
        ]);
    }

    private function calculateProfileCompletion(Caregiver $caregiver): int
    {
        $total = 10; // Total de campos importantes (sin idiomas)
        $completed = 0;

        if ($caregiver->getEmail()) $completed++;
        if ($caregiver->getFirstName()) $completed++;
        if ($caregiver->getLastName()) $completed++;
        if ($caregiver->getPhone()) $completed++;
        if ($caregiver->getBio()) $completed++;
        if ($caregiver->getYearsOfExperience() !== null) $completed++;
        if ($caregiver->getServices() && count($caregiver->getServices()) > 0) $completed++;
        if ($caregiver->getCity()) $completed++;
        if ($caregiver->getHourlyRate()) $completed++;
        if ($caregiver->hasIdentityDocument()) $completed++; // Documento de identidad

        return (int) (($completed / $total) * 100);
    }

    private function getPendingActions(Caregiver $caregiver): array
    {
        $actions = [];

        if (!$caregiver->getBio()) {
            $actions[] = 'Completar tu biografía';
        }

        if (!$caregiver->getYearsOfExperience()) {
            $actions[] = 'Añadir tus años de experiencia';
        }

        if (!$caregiver->getServices() || count($caregiver->getServices()) === 0) {
            $actions[] = 'Seleccionar los servicios que ofreces';
        }

        if (!$caregiver->hasIdentityDocument()) {
            $actions[] = 'Subir documento de identidad';
        }

        if (!$caregiver->hasInsurance()) {
            $actions[] = 'Subir certificado de seguro';
        }

        if (!$caregiver->hasBankingInfo()) {
            $actions[] = 'Configurar información bancaria';
        }

        return $actions;
    }

    #[Route('/api/caregiver/availability', name: 'api_caregiver_update_availability', methods: ['PUT'])]
    public function updateAvailability(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof Caregiver) {
            return new JsonResponse(['error' => 'Debes estar autenticado como cuidador'], 403);
        }

        $data = json_decode($request->getContent(), true);

        if (!isset($data['availability'])) {
            return new JsonResponse(['error' => 'Datos de disponibilidad inválidos'], 400);
        }

        $availability = $data['availability'];

        // Validate structure: should be an object/array
        if (!is_array($availability)) {
            return new JsonResponse(['error' => 'El formato de disponibilidad debe ser un objeto'], 400);
        }

        // Valid time slots
        $validSlots = ['morning', 'afternoon', 'evening', 'night'];

        // Valid days of the week
        $validDays = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];

        // Check if it's weekly format
        if (isset($availability['weekly']) && is_array($availability['weekly'])) {
            // Validate weekly format
            foreach ($availability['weekly'] as $day => $slots) {
                // Validate day
                if (!in_array($day, $validDays)) {
                    return new JsonResponse(['error' => 'Día inválido: ' . $day], 400);
                }

                // Validate slots array
                if (!is_array($slots)) {
                    return new JsonResponse(['error' => 'Las franjas horarias deben ser un array para ' . $day], 400);
                }

                // Validate each slot
                foreach ($slots as $slot) {
                    // Accept both old format (string) and new format (object with startTime/endTime)
                    if (is_string($slot)) {
                        // Old format: 'morning', 'afternoon', etc.
                        if (!in_array($slot, $validSlots)) {
                            return new JsonResponse(['error' => 'Franja horaria inválida: ' . $slot . ' para ' . $day], 400);
                        }
                    } elseif (is_array($slot)) {
                        // New format: must have startTime and endTime
                        if (!isset($slot['startTime']) || !isset($slot['endTime'])) {
                            return new JsonResponse(['error' => 'Cada franja horaria debe tener startTime y endTime para ' . $day], 400);
                        }
                        // Validate time format (HH:MM)
                        if (!preg_match('/^\d{2}:\d{2}$/', $slot['startTime']) || !preg_match('/^\d{2}:\d{2}$/', $slot['endTime'])) {
                            return new JsonResponse(['error' => 'Formato de hora inválido para ' . $day . '. Debe ser HH:MM'], 400);
                        }
                    } else {
                        return new JsonResponse(['error' => 'Formato de franja horaria inválido para ' . $day], 400);
                    }
                }
            }
        } else {
            // Old monthly format validation (for backward compatibility)
            foreach ($availability as $date => $slots) {
                // Validate date format (YYYY-MM-DD)
                if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
                    return new JsonResponse(['error' => 'Formato de fecha inválido: ' . $date . '. Debe ser YYYY-MM-DD'], 400);
                }

                if (!is_array($slots)) {
                    return new JsonResponse(['error' => 'Las franjas horarias deben ser un array para la fecha: ' . $date], 400);
                }

                // Validate each slot
                foreach ($slots as $slot) {
                    if (is_string($slot)) {
                        // Simple slot format
                        if (!in_array($slot, $validSlots)) {
                            return new JsonResponse(['error' => 'Franja horaria inválida: ' . $slot], 400);
                        }
                    } elseif (is_array($slot)) {
                        // Old complex format with type
                        if (!isset($slot['type'])) {
                            return new JsonResponse(['error' => 'Cada franja debe tener un tipo'], 400);
                        }
                    }
                }
            }
        }

        // Update availability
        $user->setAvailability($availability);
        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'message' => 'Disponibilidad actualizada correctamente',
            'availability' => $user->getAvailability()
        ]);
    }

    #[Route('/api/caregiver/profile/personal', name: 'api_caregiver_update_personal', methods: ['PUT'])]
    public function updatePersonalInfo(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof Caregiver) {
            return new JsonResponse(['error' => 'Debes estar autenticado como cuidador'], 403);
        }

        $data = json_decode($request->getContent(), true);

        if (isset($data['firstName'])) {
            $user->setFirstName($data['firstName']);
        }
        if (isset($data['lastName'])) {
            $user->setLastName($data['lastName']);
        }
        if (isset($data['phone'])) {
            $user->setPhone($data['phone']);
        }
        if (isset($data['address'])) {
            $user->setAddress($data['address']);
        }
        if (isset($data['city'])) {
            $user->setCity($data['city']);
        }
        if (isset($data['postalCode'])) {
            $user->setPostalCode($data['postalCode']);
        }

        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'message' => 'Información personal actualizada correctamente'
        ]);
    }

    #[Route('/api/caregiver/profile-picture', name: 'api_caregiver_upload_profile_picture', methods: ['POST'])]
    public function uploadProfilePicture(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof Caregiver) {
            return new JsonResponse(['error' => 'Debes estar autenticado como cuidador'], 403);
        }

        $file = $request->files->get('file');

        if (!$file) {
            return new JsonResponse(['error' => 'Archivo requerido'], 400);
        }

        // Validar archivo
        $allowedMimeTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        if (!in_array($file->getMimeType(), $allowedMimeTypes)) {
            return new JsonResponse(['error' => 'Solo se permiten archivos JPG, PNG o GIF'], 400);
        }

        if ($file->getSize() > 2 * 1024 * 1024) { // 2MB
            return new JsonResponse(['error' => 'El archivo es demasiado grande (máx. 2MB)'], 400);
        }

        // Eliminar foto anterior si existe
        $oldPicture = $user->getProfilePicture();
        if ($oldPicture && $oldPicture !== '/images/default-avatar.svg') {
            $oldFilePath = $this->getParameter('kernel.project_dir') . '/public' . $oldPicture;
            if (file_exists($oldFilePath)) {
                unlink($oldFilePath);
            }
        }

        // Guardar nuevo archivo
        $uploadDir = $this->getParameter('kernel.project_dir') . '/public/uploads/profile_pictures/' . $user->getId();
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $extension = $file->guessExtension();
        $fileName = 'profile_' . time() . '.' . $extension;
        $file->move($uploadDir, $fileName);

        // Actualizar entidad con ruta relativa desde public
        $relativePath = '/uploads/profile_pictures/' . $user->getId() . '/' . $fileName;
        $user->setProfilePicture($relativePath);
        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'message' => 'Foto de perfil actualizada correctamente',
            'profile_picture' => $relativePath
        ]);
    }

    #[Route('/api/caregiver/profile/professional', name: 'api_caregiver_update_professional', methods: ['PUT'])]
    public function updateProfessionalInfo(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof Caregiver) {
            return new JsonResponse(['error' => 'Debes estar autenticado como cuidador'], 403);
        }

        $data = json_decode($request->getContent(), true);

        if (isset($data['bio'])) {
            $user->setBio($data['bio']);
        }
        if (isset($data['yearsOfExperience'])) {
            $user->setYearsOfExperience((int)$data['yearsOfExperience']);
        }
        if (isset($data['hourlyRate'])) {
            $user->setHourlyRate((float)$data['hourlyRate']);
        }
        if (isset($data['services'])) {
            $user->setServices($data['services']);
        }

        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'message' => 'Información profesional actualizada correctamente'
        ]);
    }

    #[Route('/api/caregiver/certifications', name: 'api_caregiver_add_certification', methods: ['POST'])]
    public function addCertification(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof Caregiver) {
            return new JsonResponse(['error' => 'Debes estar autenticado como cuidador'], 403);
        }

        $certificationName = $request->request->get('certification');
        $file = $request->files->get('file');

        if (empty($certificationName)) {
            return new JsonResponse(['error' => 'Nombre de certificación requerido'], 400);
        }

        // Validar archivo si se envió
        if ($file) {
            $allowedMimeTypes = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
            if (!in_array($file->getMimeType(), $allowedMimeTypes)) {
                return new JsonResponse(['error' => 'Solo se permiten archivos PDF, JPG o PNG'], 400);
            }

            if ($file->getSize() > 5 * 1024 * 1024) { // 5MB
                return new JsonResponse(['error' => 'El archivo es demasiado grande (máx. 5MB)'], 400);
            }

            // Guardar archivo
            $uploadDir = $this->getParameter('kernel.project_dir') . '/var/uploads/certifications/' . $user->getId();
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            // Generar nombre de archivo seguro
            $safeFileName = preg_replace('/[^a-zA-Z0-9_-]/', '_', $certificationName);
            $extension = $file->guessExtension();
            $fileName = $safeFileName . '_' . time() . '.' . $extension;

            $file->move($uploadDir, $fileName);
        }

        $certifications = $user->getCertifications() ?? [];

        // Evitar duplicados
        if (!in_array($certificationName, $certifications)) {
            $certifications[] = $certificationName;
            $user->setCertifications($certifications);
            $entityManager->flush();
        }

        return new JsonResponse([
            'success' => true,
            'message' => 'Certificación añadida correctamente',
            'file_saved' => $file ? $fileName : null
        ]);
    }

    #[Route('/api/caregiver/certifications/view', name: 'api_caregiver_view_certification', methods: ['GET'])]
    public function viewCertification(Request $request): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof Caregiver) {
            return new JsonResponse(['error' => 'Debes estar autenticado como cuidador'], 403);
        }

        $certName = $request->query->get('name');

        if (empty($certName)) {
            return new JsonResponse(['error' => 'Nombre de certificación requerido'], 400);
        }

        // Buscar archivo en el directorio del usuario
        $uploadDir = $this->getParameter('kernel.project_dir') . '/var/uploads/certifications/' . $user->getId();

        if (!is_dir($uploadDir)) {
            return new JsonResponse(['url' => null]);
        }

        // Buscar archivos que coincidan con el nombre de la certificación
        $safeFileName = preg_replace('/[^a-zA-Z0-9_-]/', '_', $certName);
        $files = glob($uploadDir . '/' . $safeFileName . '_*.*');

        if (empty($files)) {
            return new JsonResponse(['url' => null]);
        }

        // Tomar el archivo más reciente
        $file = end($files);
        $fileName = basename($file);

        // Generar URL para servir el archivo
        return new JsonResponse([
            'url' => '/uploads/certifications/' . $user->getId() . '/' . $fileName
        ]);
    }

    #[Route('/api/caregiver/certifications', name: 'api_caregiver_remove_certification', methods: ['DELETE'])]
    public function removeCertification(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof Caregiver) {
            return new JsonResponse(['error' => 'Debes estar autenticado como cuidador'], 403);
        }

        $data = json_decode($request->getContent(), true);

        if (!isset($data['certification'])) {
            return new JsonResponse(['error' => 'Certificación inválida'], 400);
        }

        $certifications = $user->getCertifications() ?? [];
        $certifications = array_values(array_filter($certifications, function($cert) use ($data) {
            return $cert !== $data['certification'];
        }));

        $user->setCertifications($certifications);
        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'message' => 'Certificación eliminada correctamente'
        ]);
    }

    #[Route('/api/caregiver/identity-verification', name: 'api_caregiver_identity_verification', methods: ['POST'])]
    public function submitIdentityVerification(
        Request $request,
        EntityManagerInterface $entityManager,
        \App\Service\FaceVerificationService $faceVerification
    ): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof Caregiver) {
            return new JsonResponse(['error' => 'Debes estar autenticado como cuidador'], 403);
        }

        $dniPhotoFile = $request->files->get('dni_photo');
        $selfieFile = $request->files->get('selfie');

        if (!$dniPhotoFile || !$selfieFile) {
            return new JsonResponse(['error' => 'Faltan archivos requeridos'], 400);
        }

        // Validar foto DNI (imagen)
        $allowedMimeTypes = ['image/jpeg', 'image/jpg', 'image/png'];
        if (!in_array($dniPhotoFile->getMimeType(), $allowedMimeTypes)) {
            return new JsonResponse(['error' => 'La foto del DNI debe ser una imagen JPEG o PNG'], 400);
        }

        if ($dniPhotoFile->getSize() > 5 * 1024 * 1024) { // 5MB
            return new JsonResponse(['error' => 'La foto del DNI es demasiado grande (máx. 5MB)'], 400);
        }

        // Validar Selfie (imagen)
        if (!in_array($selfieFile->getMimeType(), $allowedMimeTypes)) {
            return new JsonResponse(['error' => 'La selfie debe ser una imagen JPEG o PNG'], 400);
        }

        if ($selfieFile->getSize() > 5 * 1024 * 1024) { // 5MB
            return new JsonResponse(['error' => 'La selfie es demasiado grande (máx. 5MB)'], 400);
        }

        // Guardar archivos temporalmente para procesamiento
        $uploadDir = $this->getParameter('kernel.project_dir') . '/var/uploads/verification/' . $user->getId();
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $timestamp = time();
        $dniPhotoPath = $uploadDir . '/dni_photo_' . $timestamp . '.' . $dniPhotoFile->guessExtension();
        $selfiePath = $uploadDir . '/selfie_' . $timestamp . '.' . $selfieFile->guessExtension();

        $dniPhotoFile->move($uploadDir, basename($dniPhotoPath));
        $selfieFile->move($uploadDir, basename($selfiePath));

        // Comparar rostros usando Face++ API
        $verificationResult = $faceVerification->compareFaces($dniPhotoPath, $selfiePath);

        if (!$verificationResult['success']) {
            // Limpiar archivos temporales
            $faceVerification->cleanupFiles([$dniPhotoPath, $selfiePath]);

            return new JsonResponse([
                'success' => false,
                'error' => $verificationResult['message']
            ], 400);
        }

        // Si la verificación fue exitosa, actualizar el estado del usuario
        if (isset($verificationResult['is_verified']) && $verificationResult['is_verified']) {
            $user->setIsIdentityVerified(true);
            $entityManager->flush();

            // Limpiar archivos temporales después de verificación exitosa
            $faceVerification->cleanupFiles([$dniPhotoPath, $selfiePath]);

            return new JsonResponse([
                'success' => true,
                'verified' => true,
                'confidence' => round($verificationResult['confidence'], 2),
                'message' => $verificationResult['message']
            ]);
        } else {
            // Verificación no alcanzó el umbral - mantener archivos para revisión manual
            return new JsonResponse([
                'success' => true,
                'verified' => false,
                'confidence' => round($verificationResult['confidence'], 2),
                'message' => $verificationResult['message'],
                'files_saved' => [
                    'dni_photo' => basename($dniPhotoPath),
                    'selfie' => basename($selfiePath)
                ]
            ]);
        }
    }

    #[Route('/api/caregiver/delete-account', name: 'api_caregiver_delete_account', methods: ['DELETE'])]
    public function deleteAccount(Request $request, EntityManagerInterface $entityManager, \Symfony\Bundle\SecurityBundle\Security $security): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof Caregiver) {
            return new JsonResponse(['error' => 'Debes estar autenticado como cuidador'], 403);
        }

        $userId = $user->getId();

        try {
            // 1. Hacer logout PRIMERO (antes de eliminar de BD)
            $security->logout(false);

            // 2. Eliminar archivos de certificaciones
            $certificationsDir = $this->getParameter('kernel.project_dir') . '/var/uploads/certifications/' . $userId;
            if (is_dir($certificationsDir)) {
                $this->deleteDirectory($certificationsDir);
            }

            // 3. Eliminar archivos de verificación de identidad
            $verificationDir = $this->getParameter('kernel.project_dir') . '/var/uploads/verification/' . $userId;
            if (is_dir($verificationDir)) {
                $this->deleteDirectory($verificationDir);
            }

            // 4. Eliminar el usuario (Caregiver) - WorkSchedules y Messages se eliminarán por CASCADE
            $entityManager->remove($user);
            $entityManager->flush();

            // 5. Invalidar sesión
            $request->getSession()->invalidate();

            return new JsonResponse([
                'success' => true,
                'message' => 'Cuenta eliminada correctamente'
            ]);
        } catch (\Exception $e) {
            return new JsonResponse([
                'error' => 'Error al eliminar la cuenta: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Elimina recursivamente un directorio y todo su contenido
     */
    private function deleteDirectory(string $dir): bool
    {
        if (!file_exists($dir)) {
            return true;
        }

        if (!is_dir($dir)) {
            return unlink($dir);
        }

        foreach (scandir($dir) as $item) {
            if ($item == '.' || $item == '..') {
                continue;
            }

            if (!$this->deleteDirectory($dir . DIRECTORY_SEPARATOR . $item)) {
                return false;
            }
        }

        return rmdir($dir);
    }

    #[Route('/api/caregiver/requests/{id}', name: 'api_caregiver_request_details', methods: ['GET'])]
    public function getRequestDetails(int $id, EntityManagerInterface $entityManager): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof Caregiver) {
            return new JsonResponse(['error' => 'Acceso denegado'], 403);
        }

        $request = $entityManager->getRepository(\App\Entity\WorkSchedule::class)->find($id);

        if (!$request || $request->getCaregiver()->getId() !== $user->getId()) {
            return new JsonResponse(['error' => 'Propuesta no encontrada'], 404);
        }

        $family = $request->getFamily();

        return new JsonResponse([
            'id' => $request->getId(),
            'status' => $request->getStatus(),
            'startDate' => $request->getStartDate()?->format('Y-m-d'),
            'familyMessage' => $request->getFamilyMessage(),
            'schedule' => $request->getSchedule(),
            'createdAt' => $request->getCreatedAt()->format('Y-m-d H:i:s'),
            'family' => [
                'id' => $family->getId(),
                'firstName' => $family->getFirstName(),
                'lastName' => $family->getLastName(),
                'email' => $family->getEmail(),
                'phone' => $family->getPhone(),
                'address' => $family->getAddress(),
                'postalCode' => $family->getPostalCode(),
                'city' => $family->getCity()
            ]
        ]);
    }

    #[Route('/api/caregiver/insurance', name: 'api_caregiver_upload_insurance', methods: ['POST'])]
    public function uploadInsurance(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof Caregiver) {
            return new JsonResponse(['error' => 'Debes estar autenticado como cuidador'], 403);
        }

        $file = $request->files->get('file');
        $expiryDate = $request->request->get('expiry_date');
        $company = $request->request->get('company');
        $coverageAmount = $request->request->get('coverage_amount');

        // Validar archivo
        if (!$file) {
            return new JsonResponse(['error' => 'Archivo del certificado requerido'], 400);
        }

        $allowedMimeTypes = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
        if (!in_array($file->getMimeType(), $allowedMimeTypes)) {
            return new JsonResponse(['error' => 'Solo se permiten archivos PDF, JPG o PNG'], 400);
        }

        if ($file->getSize() > 5 * 1024 * 1024) { // 5MB
            return new JsonResponse(['error' => 'El archivo es demasiado grande (máx. 5MB)'], 400);
        }

        // Validar fecha de expiración
        if (empty($expiryDate)) {
            return new JsonResponse(['error' => 'Fecha de expiración requerida'], 400);
        }

        try {
            $expiryDateTime = new \DateTime($expiryDate);
            $now = new \DateTime();

            if ($expiryDateTime <= $now) {
                return new JsonResponse(['error' => 'La fecha de expiración debe ser futura'], 400);
            }
        } catch (\Exception $e) {
            return new JsonResponse(['error' => 'Formato de fecha inválido'], 400);
        }

        // Eliminar certificado anterior si existe
        $oldCertificate = $user->getInsuranceCertificatePath();
        if ($oldCertificate) {
            $oldFilePath = $this->getParameter('kernel.project_dir') . '/var/uploads/insurance/' . $user->getId() . '/' . basename($oldCertificate);
            if (file_exists($oldFilePath)) {
                unlink($oldFilePath);
            }
        }

        // Guardar nuevo archivo
        $uploadDir = $this->getParameter('kernel.project_dir') . '/var/uploads/insurance/' . $user->getId();
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $extension = $file->guessExtension();
        $fileName = 'insurance_certificate_' . time() . '.' . $extension;
        $file->move($uploadDir, $fileName);

        // Actualizar datos del cuidador
        $user->setHasInsurance(true);
        $user->setInsuranceCertificatePath($fileName);
        $user->setInsuranceExpiryDate($expiryDateTime);

        if ($company) {
            $user->setInsuranceCompany($company);
        }

        if ($coverageAmount) {
            $user->setInsuranceCoverageAmount((int)$coverageAmount);
        }

        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'message' => 'Certificado de seguro subido correctamente',
            'insurance' => [
                'has_insurance' => true,
                'expiry_date' => $expiryDateTime->format('Y-m-d'),
                'company' => $user->getInsuranceCompany(),
                'coverage_amount' => $user->getInsuranceCoverageAmount(),
                'is_valid' => $user->isInsuranceValid()
            ]
        ]);
    }

    #[Route('/api/caregiver/insurance', name: 'api_caregiver_delete_insurance', methods: ['DELETE'])]
    public function deleteInsurance(EntityManagerInterface $entityManager): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof Caregiver) {
            return new JsonResponse(['error' => 'Debes estar autenticado como cuidador'], 403);
        }

        if (!$user->hasInsurance()) {
            return new JsonResponse(['error' => 'No tienes un certificado de seguro cargado'], 404);
        }

        // Eliminar archivo
        $certificatePath = $user->getInsuranceCertificatePath();
        if ($certificatePath) {
            $filePath = $this->getParameter('kernel.project_dir') . '/var/uploads/insurance/' . $user->getId() . '/' . basename($certificatePath);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        // Limpiar datos
        $user->setHasInsurance(false);
        $user->setInsuranceCertificatePath(null);
        $user->setInsuranceExpiryDate(null);
        $user->setInsuranceCompany(null);
        $user->setInsuranceCoverageAmount(null);

        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'message' => 'Certificado de seguro eliminado correctamente'
        ]);
    }

    #[Route('/api/caregiver/insurance/view', name: 'api_caregiver_view_insurance', methods: ['GET'])]
    public function viewInsurance(): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof Caregiver) {
            return new JsonResponse(['error' => 'Debes estar autenticado como cuidador'], 403);
        }

        if (!$user->hasInsurance() || !$user->getInsuranceCertificatePath()) {
            return new JsonResponse(['error' => 'No tienes un certificado de seguro cargado'], 404);
        }

        $filePath = '/var/uploads/insurance/' . $user->getId() . '/' . $user->getInsuranceCertificatePath();
        $fullPath = $this->getParameter('kernel.project_dir') . $filePath;

        if (!file_exists($fullPath)) {
            return new JsonResponse(['error' => 'Archivo no encontrado'], 404);
        }

        return new JsonResponse([
            'url' => $filePath,
            'filename' => $user->getInsuranceCertificatePath()
        ]);
    }

    #[Route('/api/caregiver/identity-document', name: 'api_caregiver_upload_identity', methods: ['POST'])]
    public function uploadIdentityDocument(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof Caregiver) {
            return new JsonResponse(['error' => 'Debes estar autenticado como cuidador'], 403);
        }

        $file = $request->files->get('file');

        if (!$file) {
            return new JsonResponse(['error' => 'Archivo requerido'], 400);
        }

        // Validar archivo
        $allowedMimeTypes = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
        if (!in_array($file->getMimeType(), $allowedMimeTypes)) {
            return new JsonResponse(['error' => 'Solo se permiten archivos PDF, JPG o PNG'], 400);
        }

        if ($file->getSize() > 5 * 1024 * 1024) { // 5MB
            return new JsonResponse(['error' => 'El archivo es demasiado grande (máx. 5MB)'], 400);
        }

        // Eliminar documento anterior si existe
        $oldDocument = $user->getIdentityDocumentPath();
        if ($oldDocument) {
            $oldFilePath = $this->getParameter('kernel.project_dir') . '/var/uploads/identity/' . $user->getId() . '/' . basename($oldDocument);
            if (file_exists($oldFilePath)) {
                unlink($oldFilePath);
            }
        }

        // Guardar nuevo archivo
        $uploadDir = $this->getParameter('kernel.project_dir') . '/var/uploads/identity/' . $user->getId();
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $extension = $file->guessExtension();
        $fileName = 'identity_document_' . time() . '.' . $extension;
        $file->move($uploadDir, $fileName);

        // Actualizar entidad
        $user->setIdentityDocumentPath($fileName);
        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'message' => 'Documento de identidad subido correctamente',
            'has_document' => true,
        ]);
    }

    #[Route('/api/caregiver/identity-document', name: 'api_caregiver_delete_identity', methods: ['DELETE'])]
    public function deleteIdentityDocument(EntityManagerInterface $entityManager): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof Caregiver) {
            return new JsonResponse(['error' => 'Debes estar autenticado como cuidador'], 403);
        }

        if (!$user->hasIdentityDocument()) {
            return new JsonResponse(['error' => 'No tienes un documento cargado'], 404);
        }

        // Eliminar archivo
        $documentPath = $user->getIdentityDocumentPath();
        if ($documentPath) {
            $filePath = $this->getParameter('kernel.project_dir') . '/var/uploads/identity/' . $user->getId() . '/' . basename($documentPath);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        // Limpiar entidad
        $user->setIdentityDocumentPath(null);
        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'message' => 'Documento de identidad eliminado correctamente'
        ]);
    }

    #[Route('/api/caregiver/identity-document/view', name: 'api_caregiver_view_identity', methods: ['GET'])]
    public function viewIdentityDocument(): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof Caregiver) {
            return new JsonResponse(['error' => 'Debes estar autenticado como cuidador'], 403);
        }

        if (!$user->hasIdentityDocument() || !$user->getIdentityDocumentPath()) {
            return new JsonResponse(['error' => 'No tienes un documento cargado'], 404);
        }

        $filePath = '/var/uploads/identity/' . $user->getId() . '/' . $user->getIdentityDocumentPath();
        $fullPath = $this->getParameter('kernel.project_dir') . $filePath;

        if (!file_exists($fullPath)) {
            return new JsonResponse(['error' => 'Archivo no encontrado'], 404);
        }

        return new JsonResponse([
            'url' => $filePath,
            'filename' => $user->getIdentityDocumentPath()
        ]);
    }

    #[Route('/cuidador/dashboard/pagos', name: 'app_caregiver_payments')]
    public function payments(EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();

        if (!$user instanceof Caregiver) {
            return $this->redirectToRoute('app_home');
        }

        // Obtener todos los pagos relacionados con este cuidador
        $payments = $entityManager->getRepository(\App\Entity\Payment::class)
            ->createQueryBuilder('p')
            ->leftJoin('p.workSchedule', 'ws')
            ->where('ws.caregiver = :caregiver')
            ->setParameter('caregiver', $user)
            ->orderBy('p.createdAt', 'DESC')
            ->getQuery()
            ->getResult();

        // Calcular estadísticas
        $totalReceived = 0;
        $pending = 0;
        $inClaim = 0;

        foreach ($payments as $payment) {
            $amount = (float)$payment->getCaregiverAmount();

            if ($payment->isTransferredToCaregiver()) {
                $totalReceived += $amount;
            } elseif ($payment->isEligibleForTransfer()) {
                $pending += $amount;
            } elseif ($payment->isInClaimPeriod()) {
                $inClaim += $amount;
            }
        }

        return $this->render('caregiver/payments.html.twig', [
            'caregiver' => $user,
            'payments' => $payments,
            'stats' => [
                'totalReceived' => $totalReceived,
                'pending' => $pending,
                'inClaim' => $inClaim,
            ],
            'currentPage' => 'payments'
        ]);
    }

    #[Route('/api/caregiver/banking-info', name: 'api_caregiver_banking_info', methods: ['POST'])]
    public function saveBankingInfo(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof Caregiver) {
            return new JsonResponse(['error' => 'Debes estar autenticado como cuidador'], 403);
        }

        $data = json_decode($request->getContent(), true);

        // Validar datos requeridos
        if (empty($data['accountHolder'])) {
            return new JsonResponse(['error' => 'El titular de la cuenta es requerido'], 400);
        }

        if (empty($data['iban'])) {
            return new JsonResponse(['error' => 'El IBAN es requerido'], 400);
        }

        // Validar formato IBAN básico (2 letras + hasta 32 dígitos/letras)
        $iban = str_replace(' ', '', strtoupper($data['iban']));
        if (!preg_match('/^[A-Z]{2}[0-9A-Z]{2,32}$/', $iban)) {
            return new JsonResponse(['error' => 'Formato de IBAN inválido'], 400);
        }

        // Validar formato BIC si se proporciona (8 o 11 caracteres alfanuméricos)
        if (!empty($data['bic'])) {
            $bic = strtoupper($data['bic']);
            if (!preg_match('/^[A-Z0-9]{8}([A-Z0-9]{3})?$/', $bic)) {
                return new JsonResponse(['error' => 'Formato de BIC inválido (debe tener 8 u 11 caracteres)'], 400);
            }
        }

        // Actualizar información bancaria
        $user->setBankAccountHolder($data['accountHolder']);
        $user->setIban($data['iban']); // El setter ya normaliza el IBAN
        $user->setBic($data['bic'] ?? null); // El setter ya normaliza el BIC
        $user->setBankName($data['bankName'] ?? null);

        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'message' => 'Información bancaria guardada correctamente',
            'banking_info' => [
                'account_holder' => $user->getBankAccountHolder(),
                'masked_iban' => $user->getMaskedIban(),
                'has_banking_info' => $user->hasBankingInfo()
            ]
        ]);
    }

    #[Route('/api/caregiver/work-mode', name: 'api_caregiver_work_mode', methods: ['POST'])]
    public function updateWorkMode(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof Caregiver) {
            return new JsonResponse(['error' => 'Debes estar autenticado como cuidador'], 403);
        }

        $data = json_decode($request->getContent(), true);

        // Validar work mode
        if (empty($data['workMode']) || !in_array($data['workMode'], ['hourly', 'live-in', 'both'])) {
            return new JsonResponse(['error' => 'Modalidad de trabajo inválida'], 400);
        }

        $workMode = $data['workMode'];

        // Si ofrece trabajo interno, validar campos obligatorios
        if ($workMode === 'live-in' || $workMode === 'both') {
            // Validar tarifa mensual
            if (empty($data['monthlyRate'])) {
                return new JsonResponse(['error' => 'La tarifa mensual es obligatoria para trabajo interno'], 400);
            }
            if ($data['monthlyRate'] < 1000) {
                return new JsonResponse(['error' => 'La tarifa mensual mínima es 1.000€'], 400);
            }

            // Validar todos los campos obligatorios
            if (!isset($data['isSmoker'])) {
                return new JsonResponse(['error' => 'Debes especificar si eres fumador/a'], 400);
            }
            if (!isset($data['hasDriverLicense'])) {
                return new JsonResponse(['error' => 'Debes especificar si tienes carnet de conducir'], 400);
            }
            if (!isset($data['availableImmediately'])) {
                return new JsonResponse(['error' => 'Debes especificar tu disponibilidad'], 400);
            }
            if ($data['availableImmediately'] === false && empty($data['availableFrom'])) {
                return new JsonResponse(['error' => 'Debes especificar la fecha de disponibilidad'], 400);
            }

            // Actualizar campos de trabajo interno
            $user->setMonthlyRate((string) $data['monthlyRate']);
            $user->setIsSmoker((bool) $data['isSmoker']);
            $user->setHasDriverLicense((bool) $data['hasDriverLicense']);
            $user->setAvailableImmediately((bool) $data['availableImmediately']);

            if ($data['availableImmediately'] === false && !empty($data['availableFrom'])) {
                $user->setAvailableFrom(new \DateTime($data['availableFrom']));
            } else {
                $user->setAvailableFrom(null);
            }
        } else {
            // Si es solo hourly, limpiar campos de trabajo interno
            $user->setMonthlyRate(null);
            $user->setIsSmoker(null);
            $user->setHasDriverLicense(null);
            $user->setAvailableImmediately(null);
            $user->setAvailableFrom(null);
        }

        // Actualizar work mode
        $user->setWorkMode($workMode);

        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'message' => 'Modalidad de trabajo actualizada correctamente',
            'work_mode' => $user->getWorkMode(),
            'offers_live_in' => $user->offersLiveInWork()
        ]);
    }
}
