<?php
namespace App;

use Stripe\Webhook;

class WebhookHandler {
    public function handle(string $payload, string $sigHeader) {
        try {
            return Webhook::constructEvent(
                $payload,
                $sigHeader,
                $_ENV['STRIPE_WEBHOOK_SECRET']
            );
        } catch (\Exception $e) {
            http_response_code(400);
            exit('Webhook error: ' . $e->getMessage());
        }
    }
}
