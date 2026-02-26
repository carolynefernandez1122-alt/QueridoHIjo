<?php

namespace App\Service;

use App\Entity\WorkSchedule;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class StripePaymentService
{
    public function __construct(
        private StripeService $stripeService,
        private UrlGeneratorInterface $urlGenerator
    ) {
    }

    /**
     * Genera un link de pago Stripe para trabajo interno (live-in)
     * El monto es el 10% del salario mensual acordado
     *
     * @param WorkSchedule $workSchedule El planning confirmado
     * @return Session Sesión Stripe con el link de pago
     * @throws \Exception Si hay error al crear el link
     */
    public function generateLiveInPaymentLink(WorkSchedule $workSchedule): Session
    {
        // Validar que sea trabajo interno
        if ($workSchedule->getWorkMode() !== 'live-in') {
            throw new \Exception('Este método solo se aplica a trabajo interno');
        }

        // Calcular el 10% de la tarifa mensual acordada
        $agreedRate = (float) $workSchedule->getAgreedRate();
        $serviceFee = $agreedRate * 0.1;

        // Descripción del pago
        $description = sprintf(
            'Tarifa de gestión (10%%) para el trabajo interno con %s %s. Salario mensual acordado: %s €',
            $workSchedule->getCaregiver()->getFirstName(),
            $workSchedule->getCaregiver()->getLastName(),
            $this->formatAmount($agreedRate)
        );

        // Metadata para tracking
        $metadata = [
            'work_schedule_id' => $workSchedule->getId(),
            'family_id' => $workSchedule->getFamily()->getId(),
            'caregiver_id' => $workSchedule->getCaregiver()->getId(),
            'agreed_rate' => $agreedRate,
            'service_fee' => $serviceFee,
            'work_mode' => 'live-in',
            'payment_type' => 'live_in_service_fee',
        ];

        // Crear sesión usando el servicio Stripe existente
        $session = $this->createCustomCheckoutSession(
            $serviceFee,
            $description,
            $metadata,
            $workSchedule
        );

        return $session;
    }

    /**
     * Crea una sesión de pago personalizada para trabajo interno
     */
    private function createCustomCheckoutSession(
        float $amount,
        string $description,
        array $metadata,
        WorkSchedule $workSchedule
    ): Session {
        $amountInCents = (int) round($amount * 100);

        // URLs personalizadas para este flujo
        $successUrl = $this->urlGenerator->generate(
            'payment_success',
            ['workScheduleId' => $workSchedule->getId()],
            UrlGeneratorInterface::ABSOLUTE_URL
        );

        $cancelUrl = $this->urlGenerator->generate(
            'app_schedule_confirmed',
            ['workScheduleId' => $workSchedule->getId()],
            UrlGeneratorInterface::ABSOLUTE_URL
        ) . '?payment=cancelled';

        return Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'eur',
                    'product_data' => [
                        'name' => 'Tarifa de servicio - Trabajo interno',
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
            'customer_email' => $workSchedule->getFamily()->getEmail(),
            'expires_at' => time() + (24 * 60 * 60), // Expira en 24 horas (máximo permitido por Stripe)
        ]);
    }

    /**
     * Formatea un monto en euros para mostrar
     */
    public function formatAmount(float $amount): string
    {
        return number_format($amount, 2, ',', '.') . ' €';
    }
}
