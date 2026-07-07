<?php
$pesos =[5,20,55,10,48];

foreach($pesos as $peso){
    if($peso < 10){
        echo "El bulto: ".$peso. " es liviano <br>";
    }
    elseif($peso > 10 && $peso <= 50){
        echo "El bulto: ".$peso. " es estandar <br>";
    }
    elseif($peso > 50){
        echo "El bulto: ".$peso. " es pesado <br>";
    }
}

echo "La cantidad total de bultos procesados es: ".count($pesos)."<br>";