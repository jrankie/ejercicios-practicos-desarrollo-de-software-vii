<?php
$colores = ["rojo","verde","azul"];

echo $colores[0]."<br>";
echo $colores[2]."<br>";

$meses = [];
$meses[1] = "Enero";
$meses[2] = "Febrero";
$meses[3] = "Marzo";

//Agregar elementos al final
$colores[]="amarillo";
echo $colores[3]."<br>";

//Tamaño del arreglo
echo count($colores);

