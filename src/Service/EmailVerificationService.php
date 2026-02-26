<?php

namespace App\Service;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Twig\Environment;

class EmailVerificationService
{
    private HttpClientInterface $httpClient;

    public function __construct(
        private EntityManagerInterface $entityManager,
        private UrlGeneratorInterface $urlGenerator,
        private Environment $twig,
        private string $brevoApiKey,
        private string $brevoSenderEmail,
        private string $brevoSenderName
    ) {
        $this->httpClient = HttpClient::create();
    }

    public function sendVerificationEmail(User $user): void
    {
        // Generar token único
        $token = bin2hex(random_bytes(32));

        // Guardar token en el usuario
        $user->setVerificationToken($token);
        $this->entityManager->flush();

        // Generar URL de verificación
        $verificationUrl = $this->urlGenerator->generate(
            'app_verify_email',
            ['token' => $token],
            UrlGeneratorInterface::ABSOLUTE_URL
        );

        // Renderizar el HTML del email
        $htmlContent = $this->twig->render('emails/verification.html.twig', [
            'user' => $user,
            'verificationUrl' => $verificationUrl,
        ]);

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
                        'email' => $user->getEmail(),
                        'name' => $user->getFullName(),
                    ],
                ],
                'subject' => 'Verifica tu cuenta de QueridoHijo',
                'htmlContent' => $htmlContent,
            ],
        ]);

        // Verificar que se envió correctamente
        if ($response->getStatusCode() !== 201) {
            throw new \Exception('Error al enviar email: ' . $response->getContent(false));
        }
    }

    public function verifyEmail(string $token): ?User
    {
        // Buscar usuario por token
        $user = $this->entityManager->getRepository(User::class)->findOneBy([
            'verificationToken' => $token
        ]);

        if (!$user) {
            return null;
        }

        // Marcar como verificado y limpiar el token
        $user->setIsVerified(true);
        $user->setVerificationToken(null);
        $this->entityManager->flush();

        return $user;
    }
}
