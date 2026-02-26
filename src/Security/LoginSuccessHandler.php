<?php

namespace App\Security;

use App\Entity\Caregiver;
use App\Entity\Family;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Http\Authentication\AuthenticationSuccessHandlerInterface;

class LoginSuccessHandler implements AuthenticationSuccessHandlerInterface
{
    public function __construct(
        private RouterInterface $router
    ) {
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token): RedirectResponse
    {
        $user = $token->getUser();

        // Rediriger selon le type d'utilisateur
        if ($user instanceof Caregiver) {
            return new RedirectResponse($this->router->generate('app_caregiver_dashboard'));
        }

        if ($user instanceof Family) {
            return new RedirectResponse($this->router->generate('app_family_dashboard'));
        }

        // Par défaut, rediriger vers la page d'accueil
        return new RedirectResponse($this->router->generate('app_home'));
    }
}
