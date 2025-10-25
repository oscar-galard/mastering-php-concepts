<?php
namespace App\Infrastructure\Providers;

use App\Infrastructure\Gateways\PayPalGateway;
use App\Infrastructure\Gateways\StripeGateway;
use App\Application\Services\PaymentProcessor;

class ServiceContainer {
    private array $bindings = [];

    // Registrar dependencias
    public function bind(string $name, callable $resolver): void {
        $this->bindings[$name] = $resolver;
    }

    // Resolver dependencias
    public function make(string $name) {
        if (!isset($this->bindings[$name])) {
            throw new \Exception("No se encontró la dependencia: {$name}");
        }
        return $this->bindings[$name]($this);
    }

    // Registro de servicios
    public static function boot(): self {
        $container = new self();

        // Registrar pasarelas de pago
        $container->bind('paypal', fn() => new PayPalGateway('paypal-demo-key'));
        $container->bind('stripe', fn() => new StripeGateway('stripe-demo-key'));

        // Registrar servicio de pago (con inyección de dependencia dinámica)
        $container->bind('payment_processor', function ($c) {
            // Se decide la pasarela desde $_POST o un valor por defecto
            $method = $_POST['gateway'] ?? 'paypal';
            $gateway = $c->make($method);
            return new PaymentProcessor($gateway);
        });

        return $container;
    }
}
