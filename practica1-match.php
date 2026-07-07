<?php
$codigo=200;
$nombreCodigo = match ($codigo) {
    200 => "Petición exitosa",
    403 => "Petición denegada",
    404 => "No encontrado",
    410 => "No disponible",
    500 => "Problema inesperado",
    default => "Código de error no encontrado"
};
echo "Código $codigo: $nombreCodigo";