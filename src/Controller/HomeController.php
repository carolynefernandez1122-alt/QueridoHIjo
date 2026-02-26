<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\EmailService;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        return $this->render('home/index.html.twig');
    }

    #[Route('/contact', name: 'app_contact', methods: ['POST'])]
    public function contact(Request $request, EmailService $emailService): Response
    {
        $name = $request->request->get('name');
        $email = $request->request->get('email');
        $subject = $request->request->get('subject');
        $message = $request->request->get('message');

        // Validación básica
        if (empty($name) || empty($email) || empty($subject) || empty($message)) {
            $this->addFlash('error', 'Por favor, complete todos los campos del formulario.');
            return $this->redirect('/#contacto');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->addFlash('error', 'Por favor, introduzca un email válido.');
            return $this->redirect('/#contacto');
        }

        try {
            // Enviar email usando EmailService con API Brevo
            $emailService->sendEmail(
                recipientEmail: 'contact@queridohijo.es',
                recipientName: 'QueridoHijo Support',
                subject: 'Contacto Web: ' . $subject,
                template: 'emails/contact_form.html.twig',
                context: [
                    'name' => $name,
                    'email' => $email,
                    'subject' => $subject,
                    'message' => $message,
                ]
            );

            $this->addFlash('success', '¡Gracias por contactarnos! Hemos recibido su mensaje y le responderemos pronto.');
        } catch (\Exception $e) {
            $this->addFlash('error', 'Ha ocurrido un error al enviar el mensaje. Por favor, inténtelo de nuevo más tarde.');
        }

        return $this->redirect('/#contacto');
    }
}
