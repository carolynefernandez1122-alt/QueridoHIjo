<?php

namespace App\Service;

use Symfony\Component\HttpClient\HttpClient;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Twig\Environment;

class EmailService
{
    private HttpClientInterface $httpClient;

    public function __construct(
        private Environment $twig,
        private string $brevoApiKey,
        private string $brevoSenderEmail,
        private string $brevoSenderName
    ) {
        $this->httpClient = HttpClient::create();
    }

    public function sendEmail(
        string $recipientEmail,
        string $recipientName,
        string $subject,
        string $template,
        array $context = []
    ): void {
        // Renderizar el HTML del email
        $htmlContent = $this->twig->render($template, $context);

        // Enviar email usando API de Brevo
        $response = $this->httpClient->request('POST', 'https://api.brevo.com/v3/smtp/email', [
            'headers' => [
                'accept' => 'application/json',
                'api-key' => $this->brevoApiKey,
                'content-type' => 'application/json',
            ],
            'json' => [
                'sender' => [
                    'name' => $this->brevoSenderName,
                    'email' => $this->brevoSenderEmail,
                ],
                'to' => [
                    [
                        'email' => $recipientEmail,
                        'name' => $recipientName,
                    ],
                ],
                'subject' => $subject,
                'htmlContent' => $htmlContent,
            ],
        ]);

        // Verificar que se envió correctamente
        if ($response->getStatusCode() !== 201) {
            throw new \Exception('Error al enviar email: ' . $response->getContent(false));
        }
    }
}
