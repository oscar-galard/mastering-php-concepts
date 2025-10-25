<?php
require_once __DIR__ . '/../../vendor/autoload.php';

use App\Domain\Entities\Payment;
use App\Infrastructure\Providers\ServiceContainer;

$container = ServiceContainer::boot();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = floatval($_POST['amount'] ?? 0);

    echo "<h2>Resultado del pago:</h2>";

    try {
        $payment = new Payment($amount);

        // 💉 Resolvemos el PaymentProcessor desde el contenedor IoC
        $processor = $container->make('payment_processor');
        $processor->process($payment);

    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }

    echo '<br><a href="index.php">Volver</a>';
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pasarela de Pagos - Clean Architecture + IoC</title>
    <link rel="stylesheet" href="../../style.css">
</head>
<body>
    <h1>Pasarela de Pagos (Clean Architecture + IoC)</h1>
    <form method="POST">
        <label>Monto a pagar (USD):</label><br>
        <input type="number" name="amount" step="0.01" required><br><br>

        <label>Selecciona la pasarela:</label><br>
        <select name="gateway" required>
            <option value="paypal">PayPal</option>
            <option value="stripe">Stripe</option>
        </select><br><br>

        <button type="submit">Pagar</button>
    </form>
</body>
</html>
