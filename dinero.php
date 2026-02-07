<?php
$url = "https://open.er-api.com/v6/latest/USD";

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);
$valor = $data['rates']['MXN'] ?? null;

$resultado = null;
$cantidad = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $valor !== null) {
    $cantidad = floatval($_POST['cantidad']);
    $resultado = $cantidad * $valor;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Conversor de Divisas</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>

<div class="card">
    <h1>USD → MXN</h1>

    <form method="post">
        <input
            type="number"
            name="cantidad"
            placeholder="Cantidad en USD"
            step="0.01"
            required
        >

        <button type="submit">Convertir</button>
    </form>

    <?php if ($resultado !== null): ?>
        <div class="resultado">
            <p>
                <strong>$<?= number_format($cantidad, 2) ?> USD</strong><br>
                son<br>
                <strong>$<?= number_format($resultado, 2) ?> MXN</strong>
            </p>
            <span>Tipo de cambio: <?= $valor ?></span>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
