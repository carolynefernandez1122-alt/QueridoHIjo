<?php

namespace App\Controller\Admin;

use App\Entity\Message;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/messages')]
class MessageAdminController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
    }

    #[Route('', name: 'admin_messages')]
    public function index(Request $request): Response
    {
        $page = max(1, $request->query->getInt('page', 1));
        $perPage = $request->query->getInt('per_page', 25);
        $search = $request->query->get('search', '');
        $dateFrom = $request->query->get('date_from', '');
        $dateTo = $request->query->get('date_to', '');

        $qb = $this->entityManager->getRepository(Message::class)->createQueryBuilder('m')
            ->leftJoin('m.sender', 's')
            ->leftJoin('m.receiver', 'r');

        // Search
        if ($search) {
            $qb->andWhere('s.firstName LIKE :search OR s.lastName LIKE :search OR r.firstName LIKE :search OR r.lastName LIKE :search OR m.content LIKE :search')
               ->setParameter('search', '%' . $search . '%');
        }

        // Filter by date range
        if ($dateFrom) {
            $qb->andWhere('m.createdAt >= :dateFrom')
               ->setParameter('dateFrom', new \DateTime($dateFrom));
        }
        if ($dateTo) {
            $qb->andWhere('m.createdAt <= :dateTo')
               ->setParameter('dateTo', (new \DateTime($dateTo))->modify('+1 day'));
        }

        // Total count
        $totalQuery = clone $qb;
        $total = $totalQuery->select('COUNT(m.id)')->getQuery()->getSingleScalarResult();

        // Pagination
        $offset = ($page - 1) * $perPage;
        $messages = $qb->orderBy('m.createdAt', 'DESC')
                       ->setFirstResult($offset)
                       ->setMaxResults($perPage)
                       ->getQuery()
                       ->getResult();

        $totalPages = ceil($total / $perPage);

        // Stats
        $totalMessages = $this->entityManager->getRepository(Message::class)->count([]);

        $unreadMessages = $this->entityManager->getRepository(Message::class)
            ->createQueryBuilder('m')
            ->select('COUNT(m.id)')
            ->where('m.isRead = :false')
            ->setParameter('false', false)
            ->getQuery()
            ->getSingleScalarResult();

        // Messages today
        $today = new \DateTime('today');
        $messagesToday = $this->entityManager->getRepository(Message::class)
            ->createQueryBuilder('m')
            ->select('COUNT(m.id)')
            ->where('m.createdAt >= :today')
            ->setParameter('today', $today)
            ->getQuery()
            ->getSingleScalarResult();

        $stats = [
            'total' => $totalMessages,
            'unread' => $unreadMessages,
            'today' => $messagesToday,
        ];

        return $this->render('admin/messages/index.html.twig', [
            'messages' => $messages,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'totalPages' => $totalPages,
            'search' => $search,
            'stats' => $stats,
            'filters' => [
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
            ]
        ]);
    }

    #[Route('/{id}', name: 'admin_message_show', requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {
        $message = $this->entityManager->getRepository(Message::class)->find($id);

        if (!$message) {
            $this->addFlash('error', 'Message non trouvé');
            return $this->redirectToRoute('admin_messages');
        }

        // Get conversation between these two users
        $conversation = $this->entityManager->getRepository(Message::class)
            ->createQueryBuilder('m')
            ->where('(m.sender = :user1 AND m.receiver = :user2) OR (m.sender = :user2 AND m.receiver = :user1)')
            ->setParameter('user1', $message->getSender())
            ->setParameter('user2', $message->getReceiver())
            ->orderBy('m.createdAt', 'ASC')
            ->getQuery()
            ->getResult();

        return $this->render('admin/messages/show.html.twig', [
            'message' => $message,
            'conversation' => $conversation,
        ]);
    }

    #[Route('/{id}/delete', name: 'admin_message_delete', methods: ['POST'])]
    public function delete(int $id): Response
    {
        $message = $this->entityManager->getRepository(Message::class)->find($id);

        if (!$message) {
            $this->addFlash('error', 'Message non trouvé');
            return $this->redirectToRoute('admin_messages');
        }

        $this->entityManager->remove($message);
        $this->entityManager->flush();

        $this->addFlash('success', 'Message supprimé avec succès');
        return $this->redirectToRoute('admin_messages');
    }
}
