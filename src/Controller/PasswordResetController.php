<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\UserRepository;
use App\Service\EmailService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class PasswordResetController extends AbstractController
{
    #[Route('/olvide-contrasena', name: 'app_forgot_password')]
    public function request(Request $request, UserRepository $userRepository, EntityManagerInterface $em, EmailService $emailService): Response
    {
        if ($request->isMethod('POST')) {
            $email = $request->request->get('email');

            $user = $userRepository->findOneBy(['email' => $email]);

            if ($user) {
                // Generar token único
                $resetToken = bin2hex(random_bytes(32));
                $expiresAt = new \DateTimeImmutable('+1 hour');

                $user->setResetPasswordToken($resetToken);
                $user->setResetPasswordTokenExpiresAt($expiresAt);
                $em->flush();

                // Generar URL de reset
                $resetUrl = $this->generateUrl('app_reset_password', ['token' => $resetToken], UrlGeneratorInterface::ABSOLUTE_URL);

                // Enviar email usando EmailService con API Brevo
                try {
                    $emailService->sendEmail(
                        recipientEmail: $user->getEmail(),
                        recipientName: $user->getFullName(),
                        subject: 'Recuperación de contraseña - QueridoHijo',
                        template: 'emails/password_reset.html.twig',
                        context: [
                            'user' => $user,
                            'resetUrl' => $resetUrl,
                            'expiresAt' => $expiresAt,
                        ]
                    );
                    $this->addFlash('success', 'Te hemos enviado un email con las instrucciones para restablecer tu contraseña.');
                } catch (\Exception $e) {
                    $this->addFlash('error', 'Error al enviar el email. Por favor, inténtalo de nuevo.');
                }
            } else {
                // Por seguridad, mostrar el mismo mensaje aunque no exista el usuario
                $this->addFlash('success', 'Te hemos enviado un email con las instrucciones para restablecer tu contraseña.');
            }

            return $this->redirectToRoute('app_forgot_password');
        }

        return $this->render('security/forgot_password.html.twig');
    }

    #[Route('/restablecer-contrasena/{token}', name: 'app_reset_password')]
    public function reset(string $token, Request $request, UserRepository $userRepository, EntityManagerInterface $em, UserPasswordHasherInterface $passwordHasher): Response
    {
        $user = $userRepository->findOneBy(['resetPasswordToken' => $token]);

        if (!$user || !$user->getResetPasswordTokenExpiresAt() || $user->getResetPasswordTokenExpiresAt() < new \DateTimeImmutable()) {
            $this->addFlash('error', 'Este enlace de recuperación es inválido o ha expirado.');
            return $this->redirectToRoute('app_forgot_password');
        }

        if ($request->isMethod('POST')) {
            $password = $request->request->get('password');
            $confirmPassword = $request->request->get('confirm_password');

            if (empty($password) || strlen($password) < 6) {
                $this->addFlash('error', 'La contraseña debe tener al menos 6 caracteres.');
                return $this->redirectToRoute('app_reset_password', ['token' => $token]);
            }

            if ($password !== $confirmPassword) {
                $this->addFlash('error', 'Las contraseñas no coinciden.');
                return $this->redirectToRoute('app_reset_password', ['token' => $token]);
            }

            // Actualizar contraseña
            $hashedPassword = $passwordHasher->hashPassword($user, $password);
            $user->setPassword($hashedPassword);
            $user->setResetPasswordToken(null);
            $user->setResetPasswordTokenExpiresAt(null);
            $em->flush();

            $this->addFlash('success', '¡Tu contraseña ha sido actualizada con éxito! Ya puedes iniciar sesión.');
            return $this->redirectToRoute('app_login');
        }

        return $this->render('security/reset_password.html.twig', [
            'token' => $token,
        ]);
    }
}
