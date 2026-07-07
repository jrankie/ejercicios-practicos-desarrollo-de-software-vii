<!DOCTYPE html>
    <html lang="en">
        <head>
            <meta charset="UTF-8">
            <title> Entrenamiento Pikachu </title>
        </head>

        <body>
            <h1>Bienvenido al entrenamiento de Pikachu</h1>

            <form method="POST" action=" ">
                <label>Nivel:</label>
                <input type="number" name="nivel" placeholder="Escribe el nivel">

            <br><br>
                <label> Huir o pelear?</label>
                <br><br>
                <button type="submit" name="Pelear" value="pelea">Pelear</button>
                <button type="submit" name="Huir" value="huye">Huir</button>
            </form>
            <hr>
        </body>
    </html>


<?php



if(isset($_POST["nivel"]) && isset($_POST["Pelear"]) || isset($_POST["Huir"])) {

    $nivel = $_POST["nivel"];
    $pelear = $_POST["Pelear"];
    $huir = $_POST["Huir"];

    while ($nivel < 5) {
        if ($pelear == "pelea") {

            echo "<p> ¡Pikachu ha ganado la batalla! </p>";
            echo "<br><br>";
            $nivel++;
            echo "Has subido al nivel: " . $nivel . "<br>";
            break;
        } elseif ($huir == "huye") {
            echo "<p> ¡Pikachu ha huido de la batalla! </p>";
            echo "<br><br>";
            $nivel--;
            echo "Has bajado al nivel: " . $nivel . "<br>";
            break;
        } else
            echo "<dt> $nivel </dt>";

    }
    if ($nivel == 5)
        echo "<hr> Pikachu, estas listo para la batalla, evolucionaste al nivel $nivel!</hr>";


}
?>