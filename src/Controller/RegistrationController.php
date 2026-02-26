<?php

namespace App\Controller;

use App\Entity\Caregiver;
use App\Entity\Family;
use App\Form\Registration\CaregiverStep1Type;
use App\Form\Registration\CaregiverStep2Type;
use App\Form\Registration\CaregiverStep3Type;
use App\Form\Registration\FamilyStep1Type;
use App\Form\Registration\FamilyStep2Type;
use App\Form\Registration\FamilyStep3Type;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class RegistrationController extends AbstractController
{
    #[Route('/registro', name: 'app_register_choice')]
    public function choice(): Response
    {
        return $this->render('registration/choice.html.twig');
    }

    // ==================== REGISTRO FAMILIA ====================

    #[Route('/registro/familia/paso-1', name: 'app_register_family_step1')]
    public function familyStep1(
        Request $request,
        UserPasswordHasherInterface $passwordHasher,
        EntityManagerInterface $entityManager
    ): Response {
        $session = $request->getSession();

        // Obtener o crear el usuario en sesión
        $family = $session->get('registration_family') ?? new Family();

        $form = $this->createForm(FamilyStep1Type::class, $family);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Hash de la contraseña
            $plainPassword = $form->get('plainPassword')->getData();
            $hashedPassword = $passwordHasher->hashPassword($family, $plainPassword);
            $family->setPassword($hashedPassword);

            // Guardar en sesión
            $session->set('registration_family', $family);

            return $this->redirectToRoute('app_register_family_step2');
        }

        return $this->render('registration/family/step1.html.twig', [
            'form' => $form,
            'currentStep' => 1,
        ]);
    }

    #[Route('/registro/familia/paso-2', name: 'app_register_family_step2')]
    public function familyStep2(Request $request): Response
    {
        $session = $request->getSession();
        $family = $session->get('registration_family');

        if (!$family) {
            return $this->redirectToRoute('app_register_family_step1');
        }

        $form = $this->createForm(FamilyStep2Type::class, $family);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $session->set('registration_family', $family);
            return $this->redirectToRoute('app_register_family_step3');
        }

        return $this->render('registration/family/step2.html.twig', [
            'form' => $form,
            'currentStep' => 2,
        ]);
    }

    #[Route('/registro/familia/paso-3', name: 'app_register_family_step3')]
    public function familyStep3(
        Request $request,
        EntityManagerInterface $entityManager,
        Security $security
    ): Response {
        $session = $request->getSession();
        $family = $session->get('registration_family');

        if (!$family) {
            return $this->redirectToRoute('app_register_family_step1');
        }

        $form = $this->createForm(FamilyStep3Type::class, $family);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Verificar si el email ya existe antes de persistir
            $existingUser = $entityManager->getRepository(\App\Entity\User::class)
                ->findOneBy(['email' => $family->getEmail()]);

            if ($existingUser) {
                // Añadir error al formulario para que se muestre
                $form->addError(new FormError('Este correo electrónico ya está registrado. Por favor, vuelve al paso 1 y utiliza otro email.'));
                // Mantener los datos en sesión para no perderlos
                return $this->render('registration/family/step3.html.twig', [
                    'form' => $form,
                    'currentStep' => 3,
                ]);
            }

            // Marcar como verificado automáticamente
            $family->setIsVerified(true);

            // Registrar en base de datos
            $entityManager->persist($family);
            $entityManager->flush();

            // Limpiar la sesión
            $session->remove('registration_family');

            // Auto-login del usuario
            $security->login($family, 'form_login', 'main');

            $this->addFlash('success', '¡Bienvenido a QueridoHijo! Tu cuenta ha sido creada exitosamente.');

            return $this->redirectToRoute('app_family_dashboard');
        }

        return $this->render('registration/family/step3.html.twig', [
            'form' => $form,
            'currentStep' => 3,
        ]);
    }

    // ==================== REGISTRO CUIDADOR ====================

    #[Route('/registro/cuidador/paso-1', name: 'app_register_caregiver_step1')]
    public function caregiverStep1(
        Request $request,
        UserPasswordHasherInterface $passwordHasher,
        EntityManagerInterface $entityManager
    ): Response {
        $session = $request->getSession();
        $caregiver = $session->get('registration_caregiver') ?? new Caregiver();

        $form = $this->createForm(CaregiverStep1Type::class, $caregiver);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $plainPassword = $form->get('plainPassword')->getData();
            $hashedPassword = $passwordHasher->hashPassword($caregiver, $plainPassword);
            $caregiver->setPassword($hashedPassword);

            $session->set('registration_caregiver', $caregiver);

            return $this->redirectToRoute('app_register_caregiver_step2');
        }

        return $this->render('registration/caregiver/step1.html.twig', [
            'form' => $form,
            'currentStep' => 1,
        ]);
    }

    #[Route('/registro/cuidador/paso-2', name: 'app_register_caregiver_step2')]
    public function caregiverStep2(
        Request $request,
        EntityManagerInterface $entityManager,
        Security $security
    ): Response {
        $session = $request->getSession();
        $caregiver = $session->get('registration_caregiver');

        if (!$caregiver) {
            return $this->redirectToRoute('app_register_caregiver_step1');
        }

        $form = $this->createForm(CaregiverStep2Type::class, $caregiver);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Verificar si el email ya existe antes de persistir
            $existingUser = $entityManager->getRepository(\App\Entity\User::class)
                ->findOneBy(['email' => $caregiver->getEmail()]);

            if ($existingUser) {
                // Añadir error al formulario para que se muestre
                $form->addError(new FormError('Este correo electrónico ya está registrado. Por favor, vuelve al paso 1 y utiliza otro email.'));
                // Mantener los datos en sesión para no perderlos
                return $this->render('registration/caregiver/step2.html.twig', [
                    'form' => $form,
                    'currentStep' => 2,
                ]);
            }

            // Marcar como verificado automáticamente
            $caregiver->setIsVerified(true);

            // Marquer le profil comme complet (pour apparaître dans les recherches)
            $caregiver->setIsProfileComplete(true);

            // Registrar en base de datos
            $entityManager->persist($caregiver);
            $entityManager->flush();

            // Limpiar la sesión
            $session->remove('registration_caregiver');

            // Auto-login del usuario
            $security->login($caregiver, 'form_login', 'main');

            $this->addFlash('success', '¡Bienvenido a QueridoHijo! Tu cuenta de cuidador ha sido creada exitosamente.');

            return $this->redirectToRoute('app_caregiver_dashboard');
        }

        return $this->render('registration/caregiver/step2.html.twig', [
            'form' => $form,
            'currentStep' => 2,
        ]);
    }

    #[Route('/registro/cuidador/paso-3', name: 'app_register_caregiver_step3')]
    public function caregiverStep3(
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        $session = $request->getSession();
        $caregiver = $session->get('registration_caregiver');

        if (!$caregiver) {
            return $this->redirectToRoute('app_register_caregiver_step1');
        }

        $form = $this->createForm(CaregiverStep3Type::class, $caregiver);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Obtener datos de disponibilidad
            $availabilityData = $request->request->get('availability_data');
            if ($availabilityData) {
                $availability = json_decode($availabilityData, true);
                $caregiver->setAvailability($availability ?? []);
            }

            // Registrar en base de datos
            $entityManager->persist($caregiver);
            $entityManager->flush();

            // Limpiar la sesión
            $session->remove('registration_caregiver');

            $this->addFlash('success', '¡Tu cuenta de cuidador ha sido creada! Ahora puedes completar tu perfil.');

            return $this->redirectToRoute('app_login');
        }

        return $this->render('registration/caregiver/step3.html.twig', [
            'form' => $form,
            'currentStep' => 3,
        ]);
    }

}
