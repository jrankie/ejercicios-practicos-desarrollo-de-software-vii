<?php
$altura = 11;

echo '<dt> Entrenamiento de Mario';

echo "<dt> La altura de la bandera es: $altura </dt>";

while($altura > 1) {
    if ($altura % 3 == 0) {
        $altura = $altura / 3;
        echo "<dd> Salto largo, altura: $altura </li>";
    }
    else{
        $altura = $altura - 1;
        echo "<dd> Salto corto, altura: $altura </li>";
    }

}
echo "<dt> Mario ha completado el entrenamiento</dt>";


