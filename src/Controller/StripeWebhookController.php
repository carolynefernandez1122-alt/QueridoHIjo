<?php

namespace App\Controller;

use App\Entity\WorkSchedule;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Stripe\Webhook;
use Stripe\Exception\SignatureVerificationException;
use Psr\Log\LoggerInterface;

class StripeWebhookController extends AbstractController
{
    #[Route('/webhook/stripe', name: 'stripe_webhook', methods: ['POST'])]
    public function handleWebhook(
        Request $request,
        EntityManagerInterface $entityManager,
        LoggerInterface $logger
    ): Response {
        $payload = $request->getContent();
        $sigHeader = $request->headers->get('stripe-signature');
        $webhookSecret = $_ENV['STRIPE_WEBHOOK_SECRET'] ?? '';

        try {
            // Vérifier la signature Stripe
            if ($webhookSecret) {
                $event = Webhook::constructEvent($payload, $sigHeader, $webhookSecret);
            } else {
                // En mode test sans webhook secret
                $event = json_decode($payload, false);
            }

            $logger->info('Stripe webhook received', [
                'type' => $event->type,
                'id' => $event->id
            ]);

            // Gérer l'événement
            switch ($event->type) {
                case 'checkout.session.completed':
                    $this->handleCheckoutSessionCompleted($event->data->object, $entityManager, $logger);
                    break;

                case 'checkout.session.expired':
                    $this->handleCheckoutSessionExpired($event->data->object, $entityManager, $logger);
                    break;

                default:
                    $logger->info('Unhandled event type: ' . $event->type);
            }

            return new Response('Webhook handled', 200);

        } catch (SignatureVerificationException $e) {
            $logger->error('Webhook signature verification failed: ' . $e->getMessage());
            return new Response('Webhook signature verification failed', 400);
        } catch (\Exception $e) {
            $logger->error('Webhook error: ' . $e->getMessage());
            return new Response('Webhook error', 500);
        }
    }

    private function handleCheckoutSessionCompleted(
        $session,
        EntityManagerInterface $entityManager,
        LoggerInterface $logger
    ): void {
        $logger->info('=== CHECKOUT SESSION COMPLETED ===');
        $logger->info('Session ID: ' . $session->id);

        // Trouver le WorkSchedule correspondant
        $workSchedule = $entityManager->getRepository(WorkSchedule::class)
            ->findOneBy(['stripeSessionId' => $session->id]);

        if (!$workSchedule) {
            $logger->error('WorkSchedule not found for session: ' . $session->id);
            return;
        }

        $logger->info('WorkSchedule found: #' . $workSchedule->getId());

        // Mettre à jour le statut de paiement
        $workSchedule->setPaymentStatus('paid');
        $workSchedule->setPaymentDate(new \DateTime());

        // Enregistrer le PaymentIntent ID si disponible
        if (isset($session->payment_intent)) {
            $workSchedule->setStripePaymentIntentId($session->payment_intent);
            $logger->info('PaymentIntent ID: ' . $session->payment_intent);
        }

        $entityManager->flush();

        $logger->info('Payment status updated to "paid" for WorkSchedule #' . $workSchedule->getId());
    }

    private function handleCheckoutSessionExpired(
        $session,
        EntityManagerInterface $entityManager,
        LoggerInterface $logger
    ): void {
        $logger->info('=== CHECKOUT SESSION EXPIRED ===');
        $logger->info('Session ID: ' . $session->id);

        // Trouver le WorkSchedule correspondant
        $workSchedule = $entityManager->getRepository(WorkSchedule::class)
            ->findOneBy(['stripeSessionId' => $session->id]);

        if (!$workSchedule) {
            $logger->error('WorkSchedule not found for session: ' . $session->id);
            return;
        }

        $logger->info('WorkSchedule found: #' . $workSchedule->getId());

        // Marquer comme expiré seulement si toujours en pending
        if ($workSchedule->getPaymentStatus() === 'pending') {
            $workSchedule->setPaymentStatus('cancelled');
            $entityManager->flush();
            $logger->info('Payment status updated to "cancelled" for WorkSchedule #' . $workSchedule->getId());
        }
    }
}
