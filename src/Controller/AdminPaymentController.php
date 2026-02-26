<?php

namespace App\Controller;

use App\Entity\WorkSchedule;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin')]
class AdminPaymentController extends AbstractController
{
    #[Route('/live-in-payments', name: 'admin_live_in_payments')]
    public function liveInPayments(EntityManagerInterface $entityManager): Response
    {
        // Obtener todos los WorkSchedules de tipo live-in confirmados
        $liveInSchedules = $entityManager->getRepository(WorkSchedule::class)
            ->createQueryBuilder('ws')
            ->where('ws.workMode = :workMode')
            ->andWhere('ws.status = :status')
            ->setParameter('workMode', 'live-in')
            ->setParameter('status', 'confirmed')
            ->orderBy('ws.createdAt', 'DESC')
            ->getQuery()
            ->getResult();

        // Calcular estadísticas
        $totalPending = 0;
        $totalPaid = 0;
        $totalFailed = 0;

        foreach ($liveInSchedules as $schedule) {
            $amount = (float) $schedule->getServiceFeeAmount();

            switch ($schedule->getPaymentStatus()) {
                case 'pending':
                    $totalPending += $amount;
                    break;
                case 'paid':
                    $totalPaid += $amount;
                    break;
                case 'failed':
                    $totalFailed += $amount;
                    break;
            }
        }

        return $this->render('admin/live_in_payments.html.twig', [
            'liveInSchedules' => $liveInSchedules,
            'stats' => [
                'totalPending' => $totalPending,
                'totalPaid' => $totalPaid,
                'totalFailed' => $totalFailed,
                'totalSchedules' => count($liveInSchedules),
            ]
        ]);
    }
}
