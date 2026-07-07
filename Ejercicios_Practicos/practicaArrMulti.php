<?php
    $notas = [
        ["Nombre"=>"Gustavo",
            "Materia"=> "Redes", "NotaRed" => 89,
            "Materia2" => "Programacion","NotaProg" => 97,
            "Materia3" => "Ingles","NotaIng" => 98
        ],
        ["Nombre"=>"Luis",
            "Materia"=> "Redes", "NotaRed" => 70,
            "Materia2" => "Programacion","NotaProg" => 65,
            "Materia3" => "Ingles","NotaIng" => 89
        ],
        ["Nombre"=>"Cesar",
            "Materia"=> "Redes", "NotaRed" => 89,
            "Materia2" => "Programacion","NotaProg" => 97,
            "Materia3" => "Ingles","NotaIng" => 98
        ],
    ];

    array_column($notas,"NotaProg");

    foreach($notas as $nota){
        echo "Estudiante: ".$nota["Nombre"]."<br>"."Notas: <br>".$nota["Materia"].": ".$nota["NotaRed"]."<br>".$nota["Materia2"].": ".$nota["NotaProg"]."<br>".$nota["Materia3"].": ".$nota["NotaIng"]."<br>"."<br>";
    }