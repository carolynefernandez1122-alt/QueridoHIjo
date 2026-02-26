<?php

namespace App\Service;

use App\Entity\BlogPost;
use Psr\Log\LoggerInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class TelegramService
{
    private string $baseUrl;

    public function __construct(
        private HttpClientInterface $httpClient,
        private LoggerInterface $logger,
        private string $blogBaseUrl,
        private string $botToken,
        private string $chatId
    ) {
        if (!$this->botToken || !$this->chatId) {
            throw new \RuntimeException('TELEGRAM_BOT_TOKEN ou TELEGRAM_CHAT_ID non configurés dans .env');
        }

        $this->baseUrl = 'https://api.telegram.org/bot' . $this->botToken;
    }

    /**
     * Envoie une notification de validation d'article
     */
    public function sendArticleValidationRequest(BlogPost $article): bool
    {
        $this->logger->info('[Telegram] Envoi notification validation pour article: ' . $article->getTitle());

        $previewUrl = $this->blogBaseUrl . '/blog/preview/' . $article->getValidationToken();

        // Utilise HTML au lieu de Markdown (plus permissif)
        $message = "🤖 <b>Nouvel article généré !</b>\n\n";
        $message .= "📝 <b>Titre :</b> " . htmlspecialchars($article->getTitle(), ENT_QUOTES, 'UTF-8') . "\n";
        $message .= "📂 <b>Catégorie :</b> " . htmlspecialchars($article->getCategory(), ENT_QUOTES, 'UTF-8') . "\n";
        $message .= "📅 <b>Publication prévue :</b> Demain 10h00\n\n";

        if ($article->getExcerpt()) {
            $excerpt = substr($article->getExcerpt(), 0, 200);
            $message .= htmlspecialchars($excerpt, ENT_QUOTES, 'UTF-8');
            if (strlen($article->getExcerpt()) > 200) {
                $message .= '...';
            }
            $message .= "\n\n";
        }

        $message .= "🔗 <a href=\"" . $previewUrl . "\">Prévisualiser l'article</a>\n\n";
        $message .= "👇 <b>Valider la publication ?</b>";

        // Boutons inline (utilise l'ID au lieu du token - limite Telegram: 64 chars)
        $keyboard = [
            'inline_keyboard' => [
                [
                    ['text' => '✅ Publier', 'callback_data' => 'approve_' . $article->getId()],
                    ['text' => '❌ Rejeter', 'callback_data' => 'reject_' . $article->getId()],
                ]
            ]
        ];

        try {
            $response = $this->httpClient->request('POST', $this->baseUrl . '/sendMessage', [
                'json' => [
                    'chat_id' => $this->chatId,
                    'text' => $message,
                    'parse_mode' => 'HTML',  // HTML au lieu de Markdown
                    'reply_markup' => $keyboard,
                    'disable_web_page_preview' => false,
                ]
            ]);

            $statusCode = $response->getStatusCode();

            if ($statusCode === 200) {
                $this->logger->info('[Telegram] Notification envoyée avec succès');
                return true;
            } else {
                $errorBody = $response->toArray(false);  // false = ne pas throw sur erreur
                $this->logger->error('[Telegram] Erreur HTTP ' . $statusCode . ': ' . json_encode($errorBody));
                return false;
            }

        } catch (\Exception $e) {
            $this->logger->error('[Telegram] Erreur envoi notification: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Envoie une notification simple
     */
    public function sendMessage(string $message, bool $markdown = true): bool
    {
        $this->logger->info('[Telegram] Envoi message simple');

        try {
            $response = $this->httpClient->request('POST', $this->baseUrl . '/sendMessage', [
                'json' => [
                    'chat_id' => $this->chatId,
                    'text' => $message,
                    'parse_mode' => $markdown ? 'Markdown' : null,
                ]
            ]);

            return $response->getStatusCode() === 200;

        } catch (\Exception $e) {
            $this->logger->error('[Telegram] Erreur envoi message: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Répond à un callback query (bouton cliqué)
     */
    public function answerCallbackQuery(string $callbackQueryId, string $text, bool $showAlert = false): bool
    {
        try {
            $response = $this->httpClient->request('POST', $this->baseUrl . '/answerCallbackQuery', [
                'json' => [
                    'callback_query_id' => $callbackQueryId,
                    'text' => $text,
                    'show_alert' => $showAlert,
                ]
            ]);

            return $response->getStatusCode() === 200;

        } catch (\Exception $e) {
            $this->logger->error('[Telegram] Erreur answerCallbackQuery: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Édite un message existant (pour mettre à jour après validation)
     */
    public function editMessage(int $messageId, string $newText): bool
    {
        try {
            $response = $this->httpClient->request('POST', $this->baseUrl . '/editMessageText', [
                'json' => [
                    'chat_id' => $this->chatId,
                    'message_id' => $messageId,
                    'text' => $newText,
                    'parse_mode' => 'Markdown',
                ]
            ]);

            return $response->getStatusCode() === 200;

        } catch (\Exception $e) {
            $this->logger->error('[Telegram] Erreur editMessage: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Envoie une notification de publication réussie
     */
    public function sendPublicationSuccess(BlogPost $article): bool
    {
        $message = "✅ *Article publié avec succès !*\n\n";
        $message .= "📝 " . $this->escape($article->getTitle()) . "\n";
        $message .= "🔗 " . $this->blogBaseUrl . $article->getUrl() . "\n\n";

        if ($article->isPublishedOnFacebook()) {
            $message .= "📘 Également publié sur Facebook\n";
        }

        $message .= "\n🎉 Vues actuelles : " . $article->getViews();

        return $this->sendMessage($message);
    }

    /**
     * Envoie une notification d'erreur
     */
    public function sendError(string $context, string $errorMessage): bool
    {
        $message = "❌ *Erreur : {$context}*\n\n";
        $message .= "```\n" . $this->escape($errorMessage) . "\n```";

        return $this->sendMessage($message);
    }

    /**
     * Test de connexion à l'API Telegram
     */
    public function testConnection(): bool
    {
        try {
            $response = $this->httpClient->request('GET', $this->baseUrl . '/getMe');

            if ($response->getStatusCode() === 200) {
                $data = $response->toArray();
                $this->logger->info('[Telegram] Connexion OK - Bot: ' . ($data['result']['username'] ?? 'Unknown'));
                return true;
            }

            return false;

        } catch (\Exception $e) {
            $this->logger->error('[Telegram] Test connexion échoué: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Échappe les caractères spéciaux pour Markdown
     */
    private function escape(string $text): string
    {
        // Caractères spéciaux Markdown à échapper
        $chars = ['_', '*', '[', ']', '(', ')', '~', '`', '>', '#', '+', '-', '=', '|', '{', '}', '.', '!', ':'];
        foreach ($chars as $char) {
            $text = str_replace($char, '\\' . $char, $text);
        }
        return $text;
    }
}
