<?php

namespace App\Controller\Admin;

use App\Entity\WorkSchedule;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/work-schedules')]
class WorkScheduleAdminController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
    }

    #[Route('', name: 'admin_work_schedules')]
    public function index(Request $request): Response
    {
        $page = max(1, $request->query->getInt('page', 1));
        $perPage = $request->query->getInt('per_page', 25);
        $search = $request->query->get('search', '');
        $status = $request->query->get('status', '');
        $dateFrom = $request->query->get('date_from', '');
        $dateTo = $request->query->get('date_to', '');

        $qb = $this->entityManager->getRepository(WorkSchedule::class)->createQueryBuilder('ws')
            ->leftJoin('ws.family', 'f')
            ->leftJoin('ws.caregiver', 'c');

        // Search
        if ($search) {
            $qb->andWhere('f.firstName LIKE :search OR f.lastName LIKE :search OR c.firstName LIKE :search OR c.lastName LIKE :search')
               ->setParameter('search', '%' . $search . '%');
        }

        // Filter by status
        if ($status) {
            $qb->andWhere('ws.status = :status')
               ->setParameter('status', $status);
        }

        // Filter by date range
        if ($dateFrom) {
            $qb->andWhere('ws.startDate >= :dateFrom')
               ->setParameter('dateFrom', new \DateTime($dateFrom));
        }
        if ($dateTo) {
            $qb->andWhere('ws.startDate <= :dateTo')
               ->setParameter('dateTo', (new \DateTime($dateTo))->modify('+1 day'));
        }

        // Total count
        $totalQuery = clone $qb;
        $total = $totalQuery->select('COUNT(ws.id)')->getQuery()->getSingleScalarResult();

        // Pagination
        $offset = ($page - 1) * $perPage;
        $workSchedules = $qb->orderBy('ws.createdAt', 'DESC')
                            ->setFirstResult($offset)
                            ->setMaxResults($perPage)
                            ->getQuery()
                            ->getResult();

        $totalPages = ceil($total / $perPage);

        // Stats
        $stats = [
            'total' => $this->entityManager->getRepository(WorkSchedule::class)->count([]),
            'proposed' => $this->entityManager->getRepository(WorkSchedule::class)->count(['status' => 'proposed']),
            'modified' => $this->entityManager->getRepository(WorkSchedule::class)->count(['status' => 'modified']),
            'confirmed' => $this->entityManager->getRepository(WorkSchedule::class)->count(['status' => 'confirmed']),
            'rejected' => $this->entityManager->getRepository(WorkSchedule::class)->count(['status' => 'rejected']),
        ];

        return $this->render('admin/work_schedules/index.html.twig', [
            'workSchedules' => $workSchedules,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'totalPages' => $totalPages,
            'search' => $search,
            'stats' => $stats,
            'filters' => [
                'status' => $status,
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
            ]
        ]);
    }

    #[Route('/{id}', name: 'admin_work_schedule_show', requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {
        $workSchedule = $this->entityManager->getRepository(WorkSchedule::class)->find($id);

        if (!$workSchedule) {
            $this->addFlash('error', 'Planning non trouvé');
            return $this->redirectToRoute('admin_work_schedules');
        }

        return $this->render('admin/work_schedules/show.html.twig', [
            'workSchedule' => $workSchedule,
        ]);
    }

    #[Route('/{id}/change-status', name: 'admin_work_schedule_change_status', methods: ['POST'])]
    public function changeStatus(int $id, Request $request): Response
    {
        $workSchedule = $this->entityManager->getRepository(WorkSchedule::class)->find($id);

        if (!$workSchedule) {
            $this->addFlash('error', 'Planning non trouvé');
            return $this->redirectToRoute('admin_work_schedules');
        }

        $newStatus = $request->request->get('status');
        $validStatuses = ['proposed', 'modified', 'confirmed', 'rejected'];

        if (!in_array($newStatus, $validStatuses)) {
            $this->addFlash('error', 'Statut invalide');
            return $this->redirectToRoute('admin_work_schedule_show', ['id' => $id]);
        }

        $workSchedule->setStatus($newStatus);
        $this->entityManager->flush();

        $this->addFlash('success', 'Statut mis à jour avec succès');
        return $this->redirectToRoute('admin_work_schedule_show', ['id' => $id]);
    }

    #[Route('/{id}/delete', name: 'admin_work_schedule_delete', methods: ['POST'])]
    public function delete(int $id): Response
    {
        $workSchedule = $this->entityManager->getRepository(WorkSchedule::class)->find($id);

        if (!$workSchedule) {
            $this->addFlash('error', 'Planning non trouvé');
            return $this->redirectToRoute('admin_work_schedules');
        }

        $this->entityManager->remove($workSchedule);
        $this->entityManager->flush();

        $this->addFlash('success', 'Planning supprimé avec succès');
        return $this->redirectToRoute('admin_work_schedules');
    }
}
