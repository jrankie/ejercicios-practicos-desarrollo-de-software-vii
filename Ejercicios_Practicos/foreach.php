<?php
$frutas = ["manzana", "pera","uva","melon"];

foreach ($frutas as $fruta) {
    echo $fruta."<br>";
}

//Con clave e indice
foreach ($frutas as $indice => $fruta){
    echo "$indice: $fruta<br>";
}

$producto = [
    "nombre" => "Laptop",
    "marca" => "Apple",
    "precio" => 850.00,
    "stock" => 15
];
foreach($producto as $clave => $valor){
    echo "<strong>$clave:</strong> $valor<br>";
}