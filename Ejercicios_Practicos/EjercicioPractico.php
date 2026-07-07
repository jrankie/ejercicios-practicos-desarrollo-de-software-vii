<?php
$notas = [72,85,90,68,78];
$max=0;
foreach ($notas as $nota) {
    $promedio = array_sum($notas)/count($notas);

    if($nota > $max){
        $max = $nota;
    }

}



echo "El promedio de notas es: ". $promedio."<br>";
echo "La nota maxima es: ".$max;
echo "<br> La nota minima es: ".min($notas);