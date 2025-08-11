<?php
namespace App;

use Stripe\Customer;

class StripeService {
    public function createCustomer(string $email, string $name) {
        return Customer::create([
            'email' => $email,
            'name'  => $name
        ]);
    }
}
