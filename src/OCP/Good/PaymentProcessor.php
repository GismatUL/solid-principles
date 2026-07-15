<?php

namespace App\Ocp\Good;

interface PaymentMethod
{
    public function pay(float $amount): void;
}

class CreditCardPayment implements PaymentMethod
{
    public function pay(float $amount): void
    {
        // Process credit card payment.
    }
}

class PayPalPayment implements PaymentMethod
{
    public function pay(float $amount): void
    {
        // Process PayPal payment.
    }
}

class PaymentProcessor
{
    public function process(PaymentMethod $paymentMethod, float $amount): void
    {
        $paymentMethod->pay($amount);
    }
}
