<?php

namespace App\Controller;

use App\Entity\Caregiver;
use App\Entity\Family;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    #[Route('/iniciar-sesion', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        // Si el usuario ya está conectado, redirigir según su tipo
        if ($user = $this->getUser()) {
            if ($user instanceof Caregiver) {
                return $this->redirectToRoute('app_caregiver_dashboard');
            }
            if ($user instanceof Family) {
                // TODO: créer le dashboard famille
                return $this->redirectToRoute('app_home');
            }
            return $this->redirectToRoute('app_home');
        }

        // Obtener errores de conexión
        $error = $authenticationUtils->getLastAuthenticationError();
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    #[Route('/cerrar-sesion', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('Este método puede estar vacío - será interceptado por la configuración de logout del firewall.');
    }

    #[Route('/return-to-admin', name: 'app_return_to_admin')]
    public function returnToAdmin(Security $security): Response
    {
        // Logout current user
        $security->logout(false);

        // Redirect to admin login
        return $this->redirectToRoute('admin_login');
    }

    #[Route('/switch-user', name: 'app_switch_user')]
    public function switchUser(Request $request, Security $security, EntityManagerInterface $entityManager): Response
    {
        $session = $request->getSession();

        $userId = $session->get('_switch_to_user_id');
        $userType = $session->get('_switch_to_user_type');

        if (!$userId || !$userType) {
            $this->addFlash('error', 'Erreur lors du changement d\'utilisateur');
            return $this->redirectToRoute('admin_login');
        }

        // Remove from session
        $session->remove('_switch_to_user_id');
        $session->remove('_switch_to_user_type');

        // Get user from database
        if ($userType === 'caregiver') {
            $user = $entityManager->getRepository(Caregiver::class)->find($userId);
            $redirectRoute = 'app_caregiver_dashboard';
        } else {
            $user = $entityManager->getRepository(Family::class)->find($userId);
            $redirectRoute = 'app_family_dashboard';
        }

        if (!$user) {
            $this->addFlash('error', 'Usuario no encontrado');
            return $this->redirectToRoute('admin_login');
        }

        // Login as the target user (no need to logout, we're on a different firewall)
        $security->login($user, 'form_login', 'main');

        return $this->redirectToRoute($redirectRoute);
    }
}
