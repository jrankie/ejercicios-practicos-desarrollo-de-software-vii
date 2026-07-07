<?php
$dia = 6;
$nombre = match ($dia){
    1 => "Lunes",
    2 => "Martes",
    3 => "Miercoles",
    4 => "Jueves",
    5 => "Viernes",
    6 => "Sábado",
    7 => "Domingo",
    default => "Día invalido, error"
};

echo "El dia $dia corresonde a: $nombre";