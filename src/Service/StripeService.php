<?php

namespace App\Service;

use Stripe\Stripe;
use Stripe\Checkout\Session;
use Stripe\Exception\ApiErrorException;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class StripeService
{
    private string $secretKey;
    private string $publicKey;

    public function __construct(
        private ParameterBagInterface $params,
        private UrlGeneratorInterface $urlGenerator,
        string $stripePublicKeyTest,
        string $stripeSecretKeyTest,
        string $stripePublicKeyProd,
        string $stripeSecretKeyProd
    ) {
        // Utiliser les clés de test en dev, prod en production
        $isProduction = $this->params->get('kernel.environment') === 'prod';

        $this->secretKey = $isProduction ? $stripeSecretKeyProd : $stripeSecretKeyTest;
        $this->publicKey = $isProduction ? $stripePublicKeyProd : $stripePublicKeyTest;

        if (!empty($this->secretKey)) {
            Stripe::setApiKey($this->secretKey);
        }
    }

    /**
     * Récupérer la clé publique Stripe (pour le frontend)
     */
    public function getPublicKey(): string
    {
        return $this->publicKey;
    }

    /**
     * Créer une session de paiement Stripe Checkout
     *
     * @param float $amount Montant en euros
     * @param string $description Description du paiement
     * @param array $metadata Métadonnées additionnelles
     * @return Session
     * @throws ApiErrorException
     */
    public function createCheckoutSession(
        float $amount,
        string $description,
        array $metadata = []
    ): Session {
        // Convertir le montant en centimes
        $amountInCents = (int)($amount * 100);

        // Générer les URLs de succès et d'annulation
        $successUrl = $this->urlGenerator->generate(
            'app_payment_success',
            [],
            UrlGeneratorInterface::ABSOLUTE_URL
        ) . '?session_id={CHECKOUT_SESSION_ID}';

        $cancelUrl = $this->urlGenerator->generate(
            'app_payment_cancel',
            [],
            UrlGeneratorInterface::ABSOLUTE_URL
        );

        // Créer la session Stripe Checkout
        return Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'eur',
                    'product_data' => [
                        'name' => 'Paiement QueridoHijo',
                        'description' => $description,
                    ],
                    'unit_amount' => $amountInCents,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => $successUrl,
            'cancel_url' => $cancelUrl,
            'metadata' => $metadata,
        ]);
    }

    /**
     * Récupérer une session de paiement par son ID
     *
     * @param string $sessionId
     * @return Session
     * @throws ApiErrorException
     */
    public function retrieveSession(string $sessionId): Session
    {
        return Session::retrieve($sessionId);
    }
}
