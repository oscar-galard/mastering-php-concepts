<?php
namespace App\Infrastructure\Gateways;

use App\Domain\Contracts\PaymentGateway;

abstract class BaseGateway implements PaymentGateway {
    protected string $apiKey;
    protected bool $connected = false;

    public function __construct(string $apiKey) {
        $this->apiKey = $apiKey;
    }

    public function connect(): bool {
        echo "Conectando con la API usando la clave {$this->apiKey}...<br>";
        $this->connected = true;
        return true;
    }

    abstract public function pay(float $amount): bool;

    public function disconnect(): void {
        echo "Desconectando...<br><br>";
        $this->connected = false;
    }
}
