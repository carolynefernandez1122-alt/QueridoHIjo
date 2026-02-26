<?php

namespace App\Controller;

use App\Entity\Caregiver;
use App\Entity\Family;
use App\Entity\Message;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
class MessageController extends AbstractController
{
    #[Route('/cuidador/mensajes', name: 'app_caregiver_messages')]
    public function caregiverMessages(Request $request, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();

        if (!$user instanceof Caregiver) {
            return $this->redirectToRoute('app_home');
        }

        // Obtener todas las conversaciones (agrupadas por sender/receiver)
        $messages = $entityManager->getRepository(Message::class)
            ->createQueryBuilder('m')
            ->where('m.receiver = :user OR m.sender = :user')
            ->setParameter('user', $user)
            ->orderBy('m.createdAt', 'DESC')
            ->getQuery()
            ->getResult();

        // Grouper les messages par conversation
        $conversations = [];
        foreach ($messages as $message) {
            $otherUser = $message->getSender()->getId() === $user->getId()
                ? $message->getReceiver()
                : $message->getSender();

            $otherUserId = $otherUser->getId();

            if (!isset($conversations[$otherUserId])) {
                $conversations[$otherUserId] = [
                    'user' => $otherUser,
                    'messages' => [],
                    'lastMessage' => $message,
                    'unreadCount' => 0
                ];
            }

            $conversations[$otherUserId]['messages'][] = $message;

            if (!$message->isRead() && $message->getReceiver()->getId() === $user->getId()) {
                $conversations[$otherUserId]['unreadCount']++;
            }
        }

        // Trier par dernier message
        usort($conversations, function($a, $b) {
            return $b['lastMessage']->getCreatedAt() <=> $a['lastMessage']->getCreatedAt();
        });

        // Si familyId est passé en paramètre, l'ajouter au flash pour auto-sélection
        $familyId = $request->query->get('familyId');
        if ($familyId) {
            $this->addFlash('select_user_id', (int)$familyId);
        }

        return $this->render('caregiver/messages.html.twig', [
            'caregiver' => $user,
            'conversations' => $conversations,
            'currentPage' => 'messages'
        ]);
    }

    #[Route('/family/mensajes', name: 'app_family_messages')]
    public function familyMessages(EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();

        if (!$user instanceof Family) {
            return $this->redirectToRoute('app_home');
        }

        // Obtener todas las conversaciones (agrupadas por sender/receiver)
        $messages = $entityManager->getRepository(Message::class)
            ->createQueryBuilder('m')
            ->where('m.receiver = :user OR m.sender = :user')
            ->setParameter('user', $user)
            ->orderBy('m.createdAt', 'DESC')
            ->getQuery()
            ->getResult();

        // Grouper les messages par conversation
        $conversations = [];
        foreach ($messages as $message) {
            $otherUser = $message->getSender()->getId() === $user->getId()
                ? $message->getReceiver()
                : $message->getSender();

            $otherUserId = $otherUser->getId();

            if (!isset($conversations[$otherUserId])) {
                $conversations[$otherUserId] = [
                    'user' => $otherUser,
                    'messages' => [],
                    'lastMessage' => $message,
                    'unreadCount' => 0
                ];
            }

            $conversations[$otherUserId]['messages'][] = $message;

            if (!$message->isRead() && $message->getReceiver()->getId() === $user->getId()) {
                $conversations[$otherUserId]['unreadCount']++;
            }
        }

        // Trier par dernier message
        usort($conversations, function($a, $b) {
            return $b['lastMessage']->getCreatedAt() <=> $a['lastMessage']->getCreatedAt();
        });

        return $this->render('family/messages.html.twig', [
            'family' => $user,
            'conversations' => $conversations,
            'currentPage' => 'messages'
        ]);
    }

    #[Route('/api/messages/conversation/{userId}', name: 'api_get_conversation', methods: ['GET'])]
    public function getConversation(int $userId, EntityManagerInterface $entityManager): JsonResponse
    {
        $user = $this->getUser();
        $otherUser = $entityManager->getRepository(\App\Entity\User::class)->find($userId);

        if (!$otherUser) {
            return new JsonResponse(['error' => 'Usuario no encontrado'], 404);
        }

        $messages = $entityManager->getRepository(Message::class)
            ->createQueryBuilder('m')
            ->where('(m.sender = :user AND m.receiver = :other) OR (m.sender = :other AND m.receiver = :user)')
            ->setParameter('user', $user)
            ->setParameter('other', $otherUser)
            ->orderBy('m.createdAt', 'ASC')
            ->getQuery()
            ->getResult();

        // Marquer les messages comme lus
        foreach ($messages as $message) {
            if ($message->getReceiver()->getId() === $user->getId() && !$message->isRead()) {
                $message->setIsRead(true);
            }
        }
        $entityManager->flush();

        $data = [];
        foreach ($messages as $message) {
            $data[] = [
                'id' => $message->getId(),
                'content' => $message->getContent(),
                'senderId' => $message->getSender()->getId(),
                'receiverId' => $message->getReceiver()->getId(),
                'createdAt' => $message->getCreatedAt()->format('Y-m-d H:i:s'),
                'isRead' => $message->isRead(),
                'isSystemMessage' => $message->isSystemMessage(),
                'workScheduleId' => $message->getWorkSchedule()?->getId(),
                'isConfirmed' => $message->getWorkSchedule()?->getStatus() === 'confirmed'
            ];
        }

        return new JsonResponse($data);
    }

    #[Route('/api/messages/send', name: 'api_send_message', methods: ['POST'])]
    public function sendMessage(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $user = $this->getUser();
        $data = json_decode($request->getContent(), true);

        if (empty($data['receiverId']) || empty($data['content'])) {
            return new JsonResponse(['error' => 'Datos incompletos'], 400);
        }

        $receiver = $entityManager->getRepository(\App\Entity\User::class)->find($data['receiverId']);
        if (!$receiver) {
            return new JsonResponse(['error' => 'Destinatario no encontrado'], 404);
        }

        $message = new Message();
        $message->setSender($user);
        $message->setReceiver($receiver);
        $message->setContent($data['content']);

        $entityManager->persist($message);
        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'message' => [
                'id' => $message->getId(),
                'content' => $message->getContent(),
                'senderId' => $message->getSender()->getId(),
                'receiverId' => $message->getReceiver()->getId(),
                'createdAt' => $message->getCreatedAt()->format('Y-m-d H:i:s'),
                'isSystemMessage' => false
            ]
        ], 201);
    }

    #[Route('/conversacion/iniciar/{workScheduleId}', name: 'app_conversation_start')]
    public function startConversation(int $workScheduleId, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        $workSchedule = $entityManager->getRepository(\App\Entity\WorkSchedule::class)->find($workScheduleId);

        if (!$workSchedule) {
            throw $this->createNotFoundException('WorkSchedule no encontrado');
        }

        // Determinar quién es el otro usuario
        $isFamily = $user instanceof Family;
        $otherUser = $isFamily ? $workSchedule->getCaregiver() : $workSchedule->getFamily();

        // Verificar si ya existe una conversación (al menos un mensaje)
        $existingMessages = $entityManager->getRepository(Message::class)
            ->createQueryBuilder('m')
            ->where('(m.sender = :user AND m.receiver = :other) OR (m.sender = :other AND m.receiver = :user)')
            ->setParameter('user', $user)
            ->setParameter('other', $otherUser)
            ->setMaxResults(1)
            ->getQuery()
            ->getResult();

        // Si no hay conversación, crear un mensaje inicial del sistema
        if (empty($existingMessages)) {
            $message = new Message();
            $message->setSender($user);
            $message->setReceiver($otherUser);
            $message->setIsSystemMessage(true);
            $message->setWorkSchedule($workSchedule);

            if ($isFamily) {
                $content = "👋 Conversación iniciada sobre el planning confirmado.\n\n";
                $content .= "Puedes usar este chat para coordinar detalles con {$otherUser->getFirstName()}.";
            } else {
                $content = "👋 Conversación iniciada sobre el planning confirmado.\n\n";
                $content .= "Puedes usar este chat para coordinar detalles con la familia {$otherUser->getFirstName()} {$otherUser->getLastName()}.";
            }

            $message->setContent($content);
            $entityManager->persist($message);
            $entityManager->flush();

            // Forcer Doctrine à recharger les données pour éviter problèmes de cache
            $entityManager->clear();
        }

        // Passer le userId via FlashBag pour éviter problèmes de cache
        $this->addFlash('select_user_id', $otherUser->getId());

        // Rediriger vers la page de messages
        $redirectRoute = $isFamily ? 'app_family_messages' : 'app_caregiver_messages';
        return $this->redirectToRoute($redirectRoute);
    }
}
