<?php

namespace App\Services;

use RuntimeException;
use Throwable;

class StripePaymentService
{
    public function createPaymentIntent(
        int $amountInSmallestUnit,
        string $stripePaymentMethodId,
        array $metadata = []
    ): array {
        if (! class_exists(\Stripe\StripeClient::class)) {
            throw new RuntimeException('Stripe SDK is not installed. Please run: composer require stripe/stripe-php');
        }

        $secret = (string) config('services.stripe.secret');
        if ($secret === '') {
            throw new RuntimeException('Stripe secret key is missing. Please set STRIPE_SECRET in your .env file.');
        }

        if ($amountInSmallestUnit <= 0) {
            throw new RuntimeException('Stripe payment amount must be greater than zero.');
        }

        try {
            $stripe = new \Stripe\StripeClient($secret);

            $intent = $stripe->paymentIntents->create([
                'amount' => $amountInSmallestUnit,
                'currency' => strtolower((string) config('services.stripe.currency', 'inr')),
                'payment_method' => $stripePaymentMethodId,
                'confirm' => true,
                'metadata' => $metadata,
            ]);

            $status = (string) $intent->status;
            $isPaid = in_array($status, ['succeeded', 'requires_capture'], true);

            return [
                'payment_intent_id' => (string) $intent->id,
                'client_secret' => (string) $intent->client_secret,
                'status' => $status,
                'is_paid' => $isPaid,
            ];
        } catch (Throwable $exception) {
            throw new RuntimeException('Stripe payment failed: '.$exception->getMessage(), 0, $exception);
        }
    }
}

