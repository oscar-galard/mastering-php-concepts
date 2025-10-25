<?php
namespace App\Domain\Contracts;

// Contrato que deben implementar todas las pasarelas de pago
interface PaymentGateway {
    public function connect(): bool;
    public function pay(float $amount): bool;
    public function disconnect(): void;
}
