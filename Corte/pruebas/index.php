<?php

require "../Encoder/app.php";

$maquina = $_GET('maquinas');
$veces = $_GET('veces');

if($maquinas !== null & $maquina !== "" && $veces>0){
    for($i=1;$i<=$veces;$i++){
    mysqli_query($conn,"INSERT INTO `lecturas`( `valor`, `estado`, `fecha`, `maquina`) VALUES ('$i','Corte','2026-11-26 00:00','$maquina' ");
    }
    header("index.html");
}else{
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <body>
        <form class="form-control" action="index.php" method="get" >
            <div class="form-control">
                <label for="maquinas">Seleciona una maquina</label>
                <select name="maquinas" id="maquinas" required>
                    <option value="" disabled></option>
                    <option value="M6">6</option>
                    <option value="M5">5</option>
                    <option value="M4">4</option>
                    <option value="M3">3</option>
                    <option value="M2">2</option>
                    <option value="M1">1</option>
                                        
                </select>
            </div>
            <div class="form-contrl">
                <label for="veces">Cuantos</label>
                <input type="number" id="veces" name="'veces" min="0" required>
            </div>
            <div class="form-control">
                <button class="btn" type="submit">Enviar</button>
            </div>
        </form>
    </body>
    </html>

    <?php
}
