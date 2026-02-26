<?php

namespace App\Service;

use App\Entity\BlogPost;
use Psr\Log\LoggerInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class FacebookService
{
    public function __construct(
        private HttpClientInterface $httpClient,
        private LoggerInterface $logger,
        private string $blogBaseUrl,
        private string $projectDir,
        private string $pageId,
        private string $accessToken,
        private string $apiVersion
    ) {
        if (!$this->pageId || !$this->accessToken) {
            throw new \RuntimeException('FACEBOOK_PAGE_ID ou FACEBOOK_ACCESS_TOKEN non configurés dans .env');
        }
    }

    /**
     * Publie un article sur Facebook avec image
     */
    public function publishPost(BlogPost $article): ?string
    {
        $this->logger->info('[Facebook] Publication de l\'article: ' . $article->getTitle());

        if (!$article->getFacebookPostContent()) {
            $this->logger->warning('[Facebook] Pas de contenu Facebook défini pour l\'article');
            return null;
        }

        if (!$article->getImagePath()) {
            $this->logger->warning('[Facebook] Pas d\'image définie pour l\'article');
            return null;
        }

        // Préparer le message Facebook avec le lien vers l'article
        $message = $article->getFacebookPostContent();
        $message .= "\n\n" . $this->blogBaseUrl . $article->getUrl();

        // Chemin complet de l'image
        $imagePath = $this->projectDir . '/public' . $article->getImagePath();

        if (!file_exists($imagePath)) {
            $this->logger->error('[Facebook] Image introuvable: ' . $imagePath);
            return null;
        }

        try {
            // Publier avec photo via l'API Graph
            $response = $this->httpClient->request('POST', "https://graph.facebook.com/{$this->apiVersion}/{$this->pageId}/photos", [
                'body' => [
                    'message' => $message,
                    'url' => $this->blogBaseUrl . $article->getImagePath(), // URL publique de l'image
                    'access_token' => $this->accessToken,
                ]
            ]);

            $statusCode = $response->getStatusCode();

            if ($statusCode === 200) {
                $data = $response->toArray();
                $postId = $data['id'] ?? null;

                if ($postId) {
                    $this->logger->info('[Facebook] Post publié avec succès: ' . $postId);
                    return $postId;
                }
            }

            $this->logger->error('[Facebook] Erreur HTTP: ' . $statusCode);
            return null;

        } catch (\Exception $e) {
            $this->logger->error('[Facebook] Erreur publication: ' . $e->getMessage());

            // Fallback: publier sans image si l'upload d'image échoue
            try {
                $this->logger->info('[Facebook] Tentative de publication sans image...');
                return $this->publishTextOnly($message);
            } catch (\Exception $e2) {
                $this->logger->error('[Facebook] Échec publication fallback: ' . $e2->getMessage());
                return null;
            }
        }
    }

    /**
     * Publie uniquement du texte (fallback si image échoue)
     */
    private function publishTextOnly(string $message): ?string
    {
        try {
            $response = $this->httpClient->request('POST', "https://graph.facebook.com/{$this->apiVersion}/{$this->pageId}/feed", [
                'body' => [
                    'message' => $message,
                    'access_token' => $this->accessToken,
                ]
            ]);

            if ($response->getStatusCode() === 200) {
                $data = $response->toArray();
                $postId = $data['id'] ?? null;

                if ($postId) {
                    $this->logger->info('[Facebook] Post texte publié: ' . $postId);
                    return $postId;
                }
            }

            return null;

        } catch (\Exception $e) {
            $this->logger->error('[Facebook] Erreur publication texte: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Supprime un post Facebook
     */
    public function deletePost(string $postId): bool
    {
        $this->logger->info('[Facebook] Suppression du post: ' . $postId);

        try {
            $response = $this->httpClient->request('DELETE', "https://graph.facebook.com/{$this->apiVersion}/{$postId}", [
                'query' => [
                    'access_token' => $this->accessToken,
                ]
            ]);

            return $response->getStatusCode() === 200;

        } catch (\Exception $e) {
            $this->logger->error('[Facebook] Erreur suppression post: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Récupère les informations d'un post
     */
    public function getPost(string $postId): ?array
    {
        try {
            $response = $this->httpClient->request('GET', "https://graph.facebook.com/{$this->apiVersion}/{$postId}", [
                'query' => [
                    'fields' => 'id,message,created_time,permalink_url,likes.summary(true),comments.summary(true),shares',
                    'access_token' => $this->accessToken,
                ]
            ]);

            if ($response->getStatusCode() === 200) {
                return $response->toArray();
            }

            return null;

        } catch (\Exception $e) {
            $this->logger->error('[Facebook] Erreur récupération post: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Test de connexion à l'API Facebook
     */
    public function testConnection(): bool
    {
        try {
            $response = $this->httpClient->request('GET', "https://graph.facebook.com/{$this->apiVersion}/{$this->pageId}", [
                'query' => [
                    'fields' => 'id,name,fan_count',
                    'access_token' => $this->accessToken,
                ]
            ]);

            if ($response->getStatusCode() === 200) {
                $data = $response->toArray();
                $this->logger->info('[Facebook] Connexion OK - Page: ' . ($data['name'] ?? 'Unknown'));
                $this->logger->info('[Facebook] Followers: ' . ($data['fan_count'] ?? 0));
                return true;
            }

            return false;

        } catch (\Exception $e) {
            $this->logger->error('[Facebook] Test connexion échoué: ' . $e->getMessage());
            return false;
        }
    }
}
