<?php
$TempDia = [
    ["numero" => "1", "Temperatura" => 28],
    ["numero" => "2", "Temperatura" => 31],
    ["numero" => "3", "Temperatura" => 27],
    ["numero" => "4", "Temperatura" => 33],
    ["numero" => "5", "Temperatura" => 30],
    ["numero" => "6", "Temperatura" => 29],
    ["numero" => "7", "Temperatura" => 32],
];

echo "<h1> Temperaturas de la semana </h1>";

$temperaturas = array_column($TempDia, "Temperatura");
$temperaturaMax = max($temperaturas);
$temperaturaMin = min($temperaturas);

$cantDiasQueSuperan=0;

$suma=0;

foreach ($TempDia as $diaTemp) {
    $suma += $diaTemp["Temperatura"];
    $promedioSemanal = $suma/7;

}

echo "<h4>Promedio Semanal : ".round($promedioSemanal,2)."<br> </h4>";


foreach ($TempDia as $diaTemp) {

    if($diaTemp["Temperatura"] > $promedioSemanal){
        echo "<strong> Día: </strong>".$diaTemp["numero"].", Temperatura: ".$diaTemp["Temperatura"]." C - Supera el promedio semanal <br>";
        $cantDiasQueSuperan++;
    }
    elseif($diaTemp["Temperatura"] < $promedioSemanal){
        echo "<strong> Día: </strong>".$diaTemp["numero"].", Temperatura: ".$diaTemp["Temperatura"]." C - Por debajo del promedio semanal <br>";

    }
    else{
        echo "<strong> Día: </strong>".$diaTemp["numero"].", Temperatura: ".$diaTemp["Temperatura"]." C - Es igual al promedio semanal <br>";
    }

}
echo "<br>";

echo "<li>La temperatura mas alta es: ".$temperaturaMax."<br>";
echo "<li>La temperatura minima es: ".$temperaturaMin."<br><br>";
echo "El porcentaje de dias que superan los 30 C es de: ".round(($cantDiasQueSuperan/7)*100,2)."%</li>";

