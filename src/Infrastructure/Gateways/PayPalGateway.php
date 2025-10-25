<?php
namespace App\Infrastructure\Gateways;

class PayPalGateway extends BaseGateway {
    public function pay(float $amount): bool {
        if (!$this->connected) {
            echo "Error: No hay conexión activa.<br>";
            return false;
        }
        echo "Pagando $amount USD con PayPal...<br>";
        return true;
    }
}
