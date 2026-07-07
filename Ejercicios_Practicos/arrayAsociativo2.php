<?php
//Este es un array con un array asociativo dentro
$alumnos =[
    ["nombre"=>"Carlos","nota"=>88],
    ["nombre"=>"Maria", "nota"=> 95],
    ["nombre" => "Luis", "nota"=> 75],
];

foreach($alumnos as $alumno){
    echo $alumno["nombre"]." - Nota: ".$alumno["nota"]."<br>";
}
