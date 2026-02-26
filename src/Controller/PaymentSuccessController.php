<?php

namespace App\Controller;

use App\Entity\Family;
use App\Entity\WorkSchedule;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Psr\Log\LoggerInterface;

#[IsGranted('ROLE_USER')]
class PaymentSuccessController extends AbstractController
{
    #[Route('/payment/success/{workScheduleId}', name: 'payment_success')]
    public function paymentSuccess(
        int $workScheduleId,
        EntityManagerInterface $entityManager,
        LoggerInterface $logger
    ): Response {
        $user = $this->getUser();

        // Vérifier que l'utilisateur est une famille
        if (!$user instanceof Family) {
            $this->addFlash('error', 'Acceso denegado');
            return $this->redirectToRoute('app_home');
        }

        // Récupérer le WorkSchedule
        $workSchedule = $entityManager->getRepository(WorkSchedule::class)->find($workScheduleId);

        if (!$workSchedule) {
            $logger->error('WorkSchedule not found: #' . $workScheduleId);
            $this->addFlash('error', 'Planificación no encontrada');
            return $this->redirectToRoute('app_family_caregivers');
        }

        // Vérifier que c'est bien la famille propriétaire
        if ($workSchedule->getFamily()->getId() !== $user->getId()) {
            $logger->error('Unauthorized payment success access', [
                'workScheduleId' => $workScheduleId,
                'userId' => $user->getId(),
                'familyId' => $workSchedule->getFamily()->getId()
            ]);
            $this->addFlash('error', 'No autorizado');
            return $this->redirectToRoute('app_family_caregivers');
        }

        $logger->info('=== PAYMENT SUCCESS ===', [
            'workScheduleId' => $workScheduleId,
            'currentStatus' => $workSchedule->getPaymentStatus()
        ]);

        // Mettre à jour le statut de paiement seulement s'il est encore pending
        if ($workSchedule->getPaymentStatus() === 'pending') {
            $workSchedule->setPaymentStatus('paid');
            $workSchedule->setPaymentDate(new \DateTime());
            $entityManager->flush();

            $logger->info('Payment status updated to "paid"', [
                'workScheduleId' => $workScheduleId
            ]);

            $this->addFlash('success', '✅ ¡Pago completado con éxito! El trabajo interno está confirmado.');
        } else {
            // Le paiement a déjà été traité
            $logger->info('Payment already processed', [
                'workScheduleId' => $workScheduleId,
                'status' => $workSchedule->getPaymentStatus()
            ]);

            if ($workSchedule->getPaymentStatus() === 'paid') {
                $this->addFlash('info', 'Este pago ya fue procesado anteriormente.');
            }
        }

        // Rediriger vers la page des cuidadores
        return $this->redirectToRoute('app_family_caregivers');
    }
}
