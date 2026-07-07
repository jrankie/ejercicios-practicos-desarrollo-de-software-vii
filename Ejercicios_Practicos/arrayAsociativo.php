<?php
$estudiante = [
    "nombre" => "Ana Lopez",
    "edad" => 20,
    "carrera" => "Informatica",
    "activo" => true
];
// Acceso por clave
echo $estudiante["nombre"]."<br>";
echo $estudiante["carrera"]."<br>";

// Cambiar un valor
$estudiante["edad"] = 21;

// Agregar nueva clave
$estudiante["promedio"] = 90;