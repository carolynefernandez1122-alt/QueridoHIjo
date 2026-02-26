<?php

namespace App\Controller\Admin;

use App\Entity\Payment;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/payments')]
class PaymentAdminController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
    }

    #[Route('', name: 'admin_payments')]
    public function index(): Response
    {
        // Obtener todos los pagos con relaciones
        $payments = $this->entityManager->getRepository(Payment::class)
            ->createQueryBuilder('p')
            ->leftJoin('p.caregiver', 'c')
            ->leftJoin('p.family', 'f')
            ->leftJoin('p.workSchedule', 'ws')
            ->addSelect('c', 'f', 'ws')
            ->orderBy('p.createdAt', 'DESC')
            ->getQuery()
            ->getResult();

        // Calcular estadísticas
        $totalCompleted = 0;
        $totalPending = 0;
        $totalFailed = 0;
        $totalRefunded = 0;
        $totalAmount = 0;
        $totalCommission = 0;
        $eligibleForTransfer = 0;
        $transferred = 0;
        $inClaimPeriod = 0;

        foreach ($payments as $payment) {
            switch ($payment->getStatus()) {
                case 'completed':
                    $totalCompleted++;
                    $totalAmount += (float)$payment->getAmount();
                    $totalCommission += (float)$payment->getPlatformCommission();

                    if ($payment->isTransferredToCaregiver()) {
                        $transferred++;
                    } elseif ($payment->isEligibleForTransfer()) {
                        $eligibleForTransfer++;
                    } elseif ($payment->isInClaimPeriod()) {
                        $inClaimPeriod++;
                    }
                    break;
                case 'pending':
                    $totalPending++;
                    break;
                case 'failed':
                    $totalFailed++;
                    break;
                case 'refunded':
                    $totalRefunded++;
                    break;
            }
        }

        return $this->render('admin/payments/index.html.twig', [
            'payments' => $payments,
            'stats' => [
                'totalCompleted' => $totalCompleted,
                'totalPending' => $totalPending,
                'totalFailed' => $totalFailed,
                'totalRefunded' => $totalRefunded,
                'totalAmount' => $totalAmount,
                'totalCommission' => $totalCommission,
                'eligibleForTransfer' => $eligibleForTransfer,
                'transferred' => $transferred,
                'inClaimPeriod' => $inClaimPeriod,
            ]
        ]);
    }

    #[Route('/{id}', name: 'admin_payment_show', methods: ['GET'])]
    public function show(int $id): Response
    {
        $payment = $this->entityManager->getRepository(Payment::class)->find($id);

        if (!$payment) {
            throw $this->createNotFoundException('Pago no encontrado');
        }

        return $this->render('admin/payments/show.html.twig', [
            'payment' => $payment,
        ]);
    }

    #[Route('/{id}/mark-transferred', name: 'admin_payment_mark_transferred', methods: ['POST'])]
    public function markAsTransferred(int $id, Request $request): JsonResponse
    {
        $payment = $this->entityManager->getRepository(Payment::class)->find($id);

        if (!$payment) {
            return new JsonResponse(['error' => 'Pago no encontrado'], 404);
        }

        // Vérifier que le paiement est éligible
        if (!$payment->isEligibleForTransfer()) {
            return new JsonResponse([
                'error' => 'Este pago no es elegible para transferencia. Debe estar completado y fuera del período de reclamación.'
            ], 400);
        }

        // Vérifier que le cuidador a des informations bancaires
        if (!$payment->getCaregiver()->hasBankingInfo()) {
            return new JsonResponse([
                'error' => 'El cuidador no ha proporcionado información bancaria.'
            ], 400);
        }

        $data = json_decode($request->getContent(), true);

        // Marquer comme transféré
        $payment->setTransferredToCaregiver(true);
        $payment->setTransferredAt(new \DateTime());

        if (isset($data['reference'])) {
            $payment->setTransferReference($data['reference']);
        }

        if (isset($data['notes'])) {
            $payment->setTransferNotes($data['notes']);
        }

        $this->entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'message' => 'Pago marcado como transferido correctamente',
            'transferred_at' => $payment->getTransferredAt()->format('Y-m-d H:i:s')
        ]);
    }

    #[Route('/{id}/banking-info', name: 'admin_payment_banking_info', methods: ['GET'])]
    public function getBankingInfo(int $id): JsonResponse
    {
        $payment = $this->entityManager->getRepository(Payment::class)->find($id);

        if (!$payment) {
            return new JsonResponse(['error' => 'Pago no encontrado'], 404);
        }

        $caregiver = $payment->getCaregiver();

        if (!$caregiver->hasBankingInfo()) {
            return new JsonResponse([
                'has_banking_info' => false,
                'message' => 'El cuidador no ha proporcionado información bancaria'
            ]);
        }

        return new JsonResponse([
            'has_banking_info' => true,
            'banking_info' => [
                'account_holder' => $caregiver->getBankAccountHolder(),
                'iban' => $caregiver->getIban(),
                'bic' => $caregiver->getBic(),
                'bank_name' => $caregiver->getBankName(),
                'amount_to_transfer' => $payment->getCaregiverAmount(),
            ],
            'caregiver' => [
                'id' => $caregiver->getId(),
                'name' => $caregiver->getFirstName() . ' ' . $caregiver->getLastName(),
                'email' => $caregiver->getEmail(),
                'phone' => $caregiver->getPhone(),
            ]
        ]);
    }
}
