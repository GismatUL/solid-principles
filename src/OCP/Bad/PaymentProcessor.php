<?php

namespace App\Ocp\Bad;

class PaymentProcessor
{
    public function process(string $type, float $amount): void
    {
        if ($type === 'credit-card') {
            // Process credit card payment.
        } elseif ($type === 'paypal') {
            // Process PayPal payment.
        }
    }
}
