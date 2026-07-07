<?php
/*Escribe un programa en PHP llamado ej11.php ue lea desde la URL el parametro velocidad (ejemplo:multa.php?velocidad=85).
Si la velodidad es menor o igual a 60km/h, muestra "sin multa". Si supera 60 pero no pasa de 80km/h, muestra "Multa de 100". Si es mayor a 80km/h,
muestra "multa de 500".
*/

$velocidad = $_GET["velocidad"];
echo "Verificacion de multas: ";
echo "<hr>";

if ($velocidad <= 60) {
    echo "Sin Multa.";
} elseif ($velocidad > 60 && $velocidad <= 80) {
    echo "Multa de 100";
} else {
    echo "Multa de 500";
}


