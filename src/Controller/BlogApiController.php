<?php

namespace App\Controller;

use App\Repository\BlogPostRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/blog')]
class BlogApiController extends AbstractController
{
    public function __construct(
        private BlogPostRepository $blogPostRepository,
        private EntityManagerInterface $entityManager
    ) {
    }

    /**
     * Approuve un article (appelé depuis Telegram)
     */
    #[Route('/validate/{token}/approve', name: 'api_blog_approve', methods: ['POST', 'GET'])]
    public function approve(string $token): JsonResponse
    {
        $article = $this->blogPostRepository->findByValidationToken($token);

        if (!$article) {
            return new JsonResponse(['error' => 'Article non trouvé'], 404);
        }

        if ($article->getStatus() !== 'draft') {
            return new JsonResponse(['error' => 'Article déjà traité'], 400);
        }

        // Changer le statut à "approved" (sera publié par la commande à 10h)
        $article->setStatus('approved');
        $this->entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'message' => 'Article approuvé, publication prévue à 10h00',
            'article' => [
                'id' => $article->getId(),
                'title' => $article->getTitle(),
                'status' => $article->getStatus(),
            ]
        ]);
    }

    /**
     * Rejette un article (appelé depuis Telegram)
     */
    #[Route('/validate/{token}/reject', name: 'api_blog_reject', methods: ['POST', 'GET'])]
    public function reject(string $token): JsonResponse
    {
        $article = $this->blogPostRepository->findByValidationToken($token);

        if (!$article) {
            return new JsonResponse(['error' => 'Article non trouvé'], 404);
        }

        if ($article->getStatus() !== 'draft') {
            return new JsonResponse(['error' => 'Article déjà traité'], 400);
        }

        // Changer le statut à "rejected"
        $article->setStatus('rejected');
        $this->entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'message' => 'Article rejeté',
            'article' => [
                'id' => $article->getId(),
                'title' => $article->getTitle(),
                'status' => $article->getStatus(),
            ]
        ]);
    }

    /**
     * Webhook pour les callbacks Telegram (boutons inline)
     */
    #[Route('/telegram/webhook', name: 'api_blog_telegram_webhook', methods: ['POST'])]
    public function telegramWebhook(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        // Vérifier si c'est un callback_query
        if (!isset($data['callback_query'])) {
            return new JsonResponse(['ok' => true]);
        }

        $callbackQuery = $data['callback_query'];
        $callbackData = $callbackQuery['data'] ?? '';

        // Parser le callback_data: "approve_ID" ou "reject_ID"
        if (str_starts_with($callbackData, 'approve_')) {
            $articleId = (int) substr($callbackData, 8);
            $article = $this->blogPostRepository->find($articleId);

            if ($article && $article->getStatus() === 'draft') {
                $article->setStatus('approved');
                $this->entityManager->flush();
                $responseText = '✅ Article approuvé ! Publication prévue à 10h00.';
            } else {
                $responseText = '❌ Article introuvable ou déjà traité.';
            }

        } elseif (str_starts_with($callbackData, 'reject_')) {
            $articleId = (int) substr($callbackData, 7);
            $article = $this->blogPostRepository->find($articleId);

            if ($article && $article->getStatus() === 'draft') {
                $article->setStatus('rejected');
                $this->entityManager->flush();
                $responseText = '❌ Article rejeté.';
            } else {
                $responseText = '❌ Article introuvable ou déjà traité.';
            }

        } else {
            $responseText = 'Action non reconnue.';
        }

        // Répondre au callback
        // Note: Dans une vraie implémentation, utiliser TelegramService->answerCallbackQuery()
        // Pour simplifier ici, on retourne juste OK

        return new JsonResponse([
            'ok' => true,
            'method' => 'answerCallbackQuery',
            'callback_query_id' => $callbackQuery['id'],
            'text' => $responseText,
            'show_alert' => true,
        ]);
    }
}
