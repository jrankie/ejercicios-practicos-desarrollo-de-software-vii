<?php
for($i=1; $i <= 3; $i++) {
    echo "i = $i <br>";
    for($j = 1; $j <= 3; $j++) {
        if($i == 2 && $j == 2) {
            continue 2; //omite el paso en el que j llega a 2, pero como el continue está dentro del for, se salta al siguiente numero.
        }
        echo "j = $j <br>";
    }
}