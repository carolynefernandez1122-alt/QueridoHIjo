<?php

namespace App\Controller\Admin;

use App\Entity\Caregiver;
use App\Entity\Family;
use App\Entity\WorkSchedule;
use App\Entity\Message;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin')]
class AdminDashboardController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
    }

    #[Route('', name: 'admin_dashboard')]
    public function index(): Response
    {
        // Statistiques générales
        $totalCaregivers = $this->entityManager->getRepository(Caregiver::class)->count([]);
        $totalFamilies = $this->entityManager->getRepository(Family::class)->count([]);
        $totalUsers = $totalCaregivers + $totalFamilies;

        // Cuidadores en attente de vérification
        $pendingVerification = $this->entityManager->getRepository(Caregiver::class)->count([
            'isIdentityVerified' => false,
            'isProfileComplete' => true
        ]);

        // Collaborations actives (plannings confirmés)
        $activeCollaborations = $this->entityManager->getRepository(WorkSchedule::class)->count([
            'status' => 'confirmed'
        ]);

        // Demandes en attente (propositions et modifications)
        $pendingRequests = $this->entityManager->getRepository(WorkSchedule::class)
            ->createQueryBuilder('ws')
            ->select('COUNT(ws.id)')
            ->where('ws.status IN (:statuses)')
            ->setParameter('statuses', ['proposed', 'modified'])
            ->getQuery()
            ->getSingleScalarResult();

        // Plannings confirmés
        $confirmedSchedules = $this->entityManager->getRepository(WorkSchedule::class)->count([
            'status' => 'confirmed'
        ]);

        // Plannings en négociation
        $negotiatingSchedules = $this->entityManager->getRepository(WorkSchedule::class)
            ->createQueryBuilder('ws')
            ->select('COUNT(ws.id)')
            ->where('ws.status IN (:statuses)')
            ->setParameter('statuses', ['proposed', 'modified'])
            ->getQuery()
            ->getSingleScalarResult();

        // Nouveaux inscrits (cette semaine)
        $weekStart = new \DateTime('monday this week');
        $newUsersThisWeek = $this->entityManager->createQueryBuilder()
            ->select('COUNT(u.id)')
            ->from('App\Entity\User', 'u')
            ->where('u.createdAt >= :weekStart')
            ->setParameter('weekStart', $weekStart)
            ->getQuery()
            ->getSingleScalarResult();

        // Nouveaux inscrits (ce mois)
        $monthStart = new \DateTime('first day of this month');
        $newUsersThisMonth = $this->entityManager->createQueryBuilder()
            ->select('COUNT(u.id)')
            ->from('App\Entity\User', 'u')
            ->where('u.createdAt >= :monthStart')
            ->setParameter('monthStart', $monthStart)
            ->getQuery()
            ->getSingleScalarResult();

        // Nouveaux inscrits (aujourd'hui)
        $today = new \DateTime('today');
        $newUsersToday = $this->entityManager->createQueryBuilder()
            ->select('COUNT(u.id)')
            ->from('App\Entity\User', 'u')
            ->where('u.createdAt >= :today')
            ->setParameter('today', $today)
            ->getQuery()
            ->getSingleScalarResult();

        // Activité récente (derniers users)
        $recentUsers = $this->entityManager->createQueryBuilder()
            ->select('u')
            ->from('App\Entity\User', 'u')
            ->orderBy('u.createdAt', 'DESC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult();

        // Derniers plannings de travail
        $recentWorkSchedules = $this->entityManager->getRepository(WorkSchedule::class)
            ->createQueryBuilder('ws')
            ->orderBy('ws.createdAt', 'DESC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult();

        // Taux de conversion (users avec collaboration / total users)
        $usersWithCollaboration = $this->entityManager->createQueryBuilder()
            ->select('COUNT(DISTINCT IDENTITY(ws.family))')
            ->from('App\Entity\WorkSchedule', 'ws')
            ->where('ws.status = :status')
            ->setParameter('status', 'confirmed')
            ->getQuery()
            ->getSingleScalarResult();

        $conversionRate = $totalUsers > 0 ? round(($usersWithCollaboration / $totalUsers) * 100, 1) : 0;

        return $this->render('admin/dashboard/index.html.twig', [
            'stats' => [
                'totalUsers' => $totalUsers,
                'totalCaregivers' => $totalCaregivers,
                'totalFamilies' => $totalFamilies,
                'pendingVerification' => $pendingVerification,
                'activeCollaborations' => $activeCollaborations,
                'pendingRequests' => $pendingRequests,
                'confirmedSchedules' => $confirmedSchedules,
                'negotiatingSchedules' => $negotiatingSchedules,
                'newUsersToday' => $newUsersToday,
                'newUsersThisWeek' => $newUsersThisWeek,
                'newUsersThisMonth' => $newUsersThisMonth,
                'conversionRate' => $conversionRate,
            ],
            'recentUsers' => $recentUsers,
            'recentWorkSchedules' => $recentWorkSchedules,
        ]);
    }

    #[Route('/caregivers', name: 'admin_caregivers')]
    public function caregivers(): Response
    {
        return $this->render('admin/caregivers/index.html.twig');
    }

    #[Route('/families', name: 'admin_families')]
    public function families(): Response
    {
        return $this->render('admin/families/index.html.twig');
    }

    #[Route('/work-schedules', name: 'admin_work_schedules')]
    public function workSchedules(): Response
    {
        return $this->render('admin/work_schedules/index.html.twig');
    }

    #[Route('/messages', name: 'admin_messages')]
    public function messages(): Response
    {
        return $this->render('admin/messages/index.html.twig');
    }

    #[Route('/administrators', name: 'admin_administrators')]
    public function administrators(): Response
    {
        return $this->render('admin/administrators/index.html.twig');
    }

}
