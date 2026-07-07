<?php
//Arreglo asociativo anidado
$postres = [
    ["nombre" => "Cinnamon Roll", "Precio" => 1.25],
    ["nombre" => "Mamallena", "Precio" => 0.75],
    ["nombre" => "Torta de Chocolate", "Precio" => 3.50],
    ["nombre" => "Empanada de Piña", "Precio" => 0.50],
];

echo "<h2> Bienvenido a la pastelería Dulce Chiriquí</h2>";
echo "<h3>Los postres disponibles son:</h3><br>";

foreach ($postres as $post){
    echo "Lleva un ".$post["nombre"]." por el precio de: $".$post["Precio"]."<br>";
}
