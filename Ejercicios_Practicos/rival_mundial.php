<?php
$paises = [
    ["Pais" => "Mexico", "Grupo" => "3"],
    ["Pais" => "Portugal", "Grupo" => "5"],
    ["Pais" => "Argentina", "Grupo" => "1"],
    ["Pais" => "Panama", "Grupo" => "3"],
    ["Pais" => "Francia", "Grupo" => "4"],
    ["Pais" => "Uruguay", "Grupo" => "5"],
    ["Pais" => "Brasil", "Grupo" => "1"],
    ["Pais" => "Inglaterra", "Grupo" => "4"],
    ["Pais" => "Alemania", "Grupo" => "2"],
    ["Pais" => "España", "Grupo" => "2"],
];

$numeroGrupo=3;

foreach($paises as $pais1){
    if($numeroGrupo == $pais1["Grupo"]){
        $paisInicial = $pais1["Pais"];
        break;
    }
}

foreach ($paises as $pais2) {

    if($numeroGrupo == $pais2["Grupo"] ){
        $paisRival = $pais2["Pais"];

    }

}

echo "El rival de ".$paisInicial." es ".$paisRival."<br>";







