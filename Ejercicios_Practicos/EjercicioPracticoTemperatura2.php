<?php
$TempDia = [
    "1" => 28,
    "2" => 31,
    "3" => 27,
    "4" => 33,
    "5" => 30,
    "6" => 29,
    "7" => 32,
];



$cantDiasQueSuperan=0;
$suma=0;

$promedioSemanal = array_sum($TempDia)/7;



echo "<h4>Promedio Semanal : ".round($promedioSemanal,2)."<br> </h4>";


foreach ($TempDia as $diaTemp) {

    if($diaTemp > $promedioSemanal){
        echo "<strong> Dia: </strong>".$diaTemp.", Temperatura: ".$diaTemp." - Supera el promedio semanal <br>";
        $cantDiasQueSuperan++;
    }
    else{
        echo "<strong> Día: </strong>".$diaTemp.", Temperatura: ".$diaTemp." - Por debajo del promedio semanal <br>";
    }
}

echo "<li>La temperatura mas alta es: ".max($TempDia)."<br>";
echo "<li>La temperatura minima es: ".min($TempDia)."<br>";
echo "El porcentaje de dias que superan los 30 C es de: ".round(($cantDiasQueSuperan/7)*100,2)."%</li>";

