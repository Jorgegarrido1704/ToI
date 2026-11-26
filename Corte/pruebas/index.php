<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $maquina = $_POST['maquinas'] ?? '';
    $veces = filter_input(INPUT_POST, 'veces', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
    ]);

    $maquinasValidas = ['M1', 'M2', 'M3', 'M4', 'M5', 'M6'];

    if (!in_array($maquina, $maquinasValidas, true) || !$veces) {
        http_response_code(400);
        exit('Selecciona una máquina y escribe una cantidad mayor que cero.');
    }

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    require __DIR__ . '/../Encoder/app.php';

    $fecha = '2026-11-26 00:00:00';
    $valor = 1;

    try {
        $stmt = $conn->prepare(
            "INSERT INTO lecturas (valor, estado, fecha, maquina)
             VALUES (?, 'Corte', ?, ?)"
        );
        $stmt->bind_param('iss', $valor, $fecha, $maquina);

        $conn->begin_transaction();

        try {
            for ($valor = 1; $valor <= $veces; $valor++) {
                $stmt->execute();
            }

            $conn->commit();
        } catch (mysqli_sql_exception $e) {
            $conn->rollback();
            throw $e;
        }
    } catch (mysqli_sql_exception $e) {
        error_log($e->getMessage());
        http_response_code(500);
        exit('Ocurrió un error al insertar las lecturas.');
    }

    header('Location: index.html', true, 303);
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar lecturas</title>
</head>
<body>
    <form action="index.php" method="post">
        <label for="maquinas">Selecciona una máquina</label>
        <select name="maquinas" id="maquinas" required>
            <option value="" selected disabled>Selecciona</option>
            <option value="M6">M6</option>
            <option value="M5">M5</option>
            <option value="M4">M4</option>
            <option value="M3">M3</option>
            <option value="M2">M2</option>
            <option value="M1">M1</option>
        </select>

        <label for="veces">Cantidad de lecturas</label>
        <input type="number" id="veces" name="veces" min="1" required>

        <button type="submit">Enviar</button>
    </form>
</body>
</html>