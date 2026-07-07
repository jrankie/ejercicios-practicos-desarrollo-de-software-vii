<?php
$pacientes=["Luis","Gustavo","Alejandro","Cesar"];
$temperaturas=[];

for($i = 0; $i < count($pacientes); $i++){
    $temperaturas[$i] = rand(35,41);
    echo "Paciente: ".$pacientes[$i]." - Temperatura: ".$temperaturas[$i]." °C <br>";
}

$promedio=(array_sum($temperaturas)/count($temperaturas));
$temperaturaMax=max($temperaturas);
echo "Temperatura promedio: ".$promedio." °C <br><br>";

for($j=0; $j<count($temperaturas); $j++){
    if($temperaturas[$j] == $temperaturaMax){
        echo "El paciente con la temperatura mas alta es: ".$pacientes[$j]."<br>";
    }
}