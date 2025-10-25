<?php
namespace App\Domain\Entities;

class Payment {
    private float $amount;

    public function __construct(float $amount) {
        if ($amount <= 0) {
            throw new \InvalidArgumentException("El monto debe ser mayor a 0.");
        }
        $this->amount = $amount;
    }

    public function getAmount(): float {
        return $this->amount;
    }
}
