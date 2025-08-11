<?php
namespace App;

use Stripe\OAuth;

class OAuthService {
    public function getAuthorizationUrl() {
        return "https://connect.stripe.com/oauth/authorize?response_type=code&client_id=" .
            $_ENV['STRIPE_CLIENT_ID'] . "&scope=read_write&redirect_uri=" . $_ENV['APP_URL'] . "/stripe-oauth.php";
    }

    public function exchangeCodeForToken(string $code) {
        return OAuth::token([
            'grant_type' => 'authorization_code',
            'code'       => $code,
        ]);
    }
}
