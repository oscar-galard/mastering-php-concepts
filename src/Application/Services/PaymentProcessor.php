<?php
namespace App\Application\Services;

use App\Domain\Contracts\PaymentGateway;
use App\Domain\Entities\Payment;

class PaymentProcessor {
    private PaymentGateway $gateway;

    // 💉 La dependencia se inyecta (no se crea internamente)
    public function __construct(PaymentGateway $gateway) {
        $this->gateway = $gateway;
    }

    public function process(Payment $payment): bool {
        $this->gateway->connect();
        $success = $this->gateway->pay($payment->getAmount());
        $this->gateway->disconnect();
        return $success;
    }
}
