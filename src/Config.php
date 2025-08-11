<?php
namespace App;

use Dotenv\Dotenv;
use Stripe\Stripe;

class Config {
    public static function load() {
        $dotenv = Dotenv::createImmutable(__DIR__ . '/../');
        $dotenv->load();

        Stripe::setApiKey($_ENV['STRIPE_SECRET_KEY']);
    }
}
