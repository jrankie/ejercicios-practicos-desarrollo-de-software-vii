<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Artemis II</title>
</head>

<body>
<h1>Fases - ARTEMIS II</h1>

<form method="POST" action="ejemplo14.php">  <!-- Changed action to the same file -->
    <label>Altitud actual:</label>
    <input type="number" name="altitud" placeholder="Escriba la altitud" required>
    <br><br>
    <input type="submit" value="Ver el estado de Artemis II">
</form>
<hr>
</body>
</html>


<?php

if(isset($_POST["altitud"])) {

    $altidud = $_POST["altitud"];
    if($altidud > 400000) {
        echo "Fase 1 (Preparacion de modulo de servicio)";
    } elseif ($altidud >= 100000 && $altidud <= 400000) {
        echo "Fase 2 (Interrupcion de comunicaciones)";
    } elseif ($altidud < 100000 && $altidud >= 22000) {
        echo "Fase 3 (Despliegue de paracaidas)";
    } elseif ($altidud >= 6000 && $altidud <= 22000) {
        echo "Fase 4 (Despliegue de paracaidas principales y aterrizaje)";
    }
    else{
        echo "Fase 5 (Aterrizando en las costas de San Diego)<br>"; // Added a default case
    }

}
?>
