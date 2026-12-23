<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $maquina = $_POST['maquinas'] ?? '';
    $veces = filter_input(INPUT_POST, 'veces', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
        
    ]);
    $dia = $_POST['fecha'] ?? '';
    $hora = $_POST['hora'] ?? '';
    $fecha = $dia.' '.$hora;

    $maquinasValidas = ['M1', 'M2', 'M3', 'M4', 'M5', 'M6'];

    if (!in_array($maquina, $maquinasValidas, true) || !$veces) {
        http_response_code(400);
        exit('Selecciona una máquina y escribe una cantidad mayor que cero.');
    }

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    require __DIR__ . '/../Encoder/app.php';

    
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

    header('Location: index.php', true, 303);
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
        <label for="fecha">Fecha de registro</label>
        <input type="date" id="fecha" name="fecha" required>
        <label for="hora">Hora del dia</label>
        <select name="hora" id="hora" required>
            <optgroup label="primer turno">
                <option value="07:30:00">07:30</option>
                <option value="08:30:00">08:30</option>
                <option value="09:30:00">09:30</option>
                <option value="10:30:00">10:30</option>
                <option value="11:30:00">11:30</option>
                <option value="12:30:00">12:30</option>
                <option value="13:30:00">13:30</option>
                <option value="14:30:00">14:30</option>
                <option value="15:30:00">15:30</option>
                <option value="16:30:00">16:30</option>
            </optgroup>
             <optgroup label="Segundo turno">
                <option value="19:30:00">19:30</option>
                <option value="20:30:00">20:30</option>
                <option value="21:30:00">21:30</option>
                <option value="22:30:00">22:30</option>
                <option value="23:30:00">23:30</option>
                <option value="00:30:00">00:30</option>
                <option value="01:30:00">01:30</option>
                <option value="02:30:00">02:30</option>
                <option value="03:30:00">03:30</option>
                <option value="04:30:00">04:30</option>
                <option value="05:30:00">05:30</option>
                <option value="06:30:00">06:30</option>
            </optgroup>
        </select>

        <button type="submit">Enviar</button>
    </form>
</body>
</html>