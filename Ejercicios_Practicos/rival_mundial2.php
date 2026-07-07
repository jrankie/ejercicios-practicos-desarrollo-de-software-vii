<?php
$paises = [
    ["Pais" => "Mexico",     "Grupo" => "3"],
    ["Pais" => "Portugal",   "Grupo" => "5"],
    ["Pais" => "Argentina",  "Grupo" => "1"],
    ["Pais" => "Panama",     "Grupo" => "3"],
    ["Pais" => "Francia",    "Grupo" => "4"],
    ["Pais" => "Uruguay",    "Grupo" => "5"],
    ["Pais" => "Brasil",     "Grupo" => "1"],
    ["Pais" => "Inglaterra", "Grupo" => "4"],
    ["Pais" => "Alemania",   "Grupo" => "2"],
    ["Pais" => "España",     "Grupo" => "2"],
];

$paisNom = "Alemania";
$grupoInicial = "";

foreach ($paises as $pais) {
    if ($pais["Pais"] == $paisNom) {
        $grupoInicial = $pais["Grupo"];
        break;
    }
}

foreach ($paises as $pais) {
    if ($pais["Grupo"] == $grupoInicial && $pais["Pais"] != $paisNom) {
        $paisRival = $pais["Pais"];
        break;
    }
}

echo "El rival de " . $paisNom . " es " . $paisRival . "<br>";
