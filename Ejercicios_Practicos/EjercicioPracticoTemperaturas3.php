<?php
$Temp = [];

for($i=1;$i<=10;$i++){
    $Temp[$i] = rand(1,30);
    echo $Temp[$i]."<br>";
}

echo "el maximo es: ".round(max($Temp),2)."<br>";
echo "el minimo es: ".round(min($Temp),2)."<br>";


