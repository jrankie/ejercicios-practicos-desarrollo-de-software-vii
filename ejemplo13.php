<!DOCTYPE html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Formulario</title>
</head>
<body>
<h1>Promedio de edades</h1>
<form method="POST" action="">
    <label> Persona 1:</label>
    <input type="number" name="edad1" placeholder="Escriba la edad"required>
    <br><br>
    <label> Persona 2:</label>
    <input type="number" name="edad2" placeholder="Escriba la edad" required>
    <br><br>
    <label>Persona 3:</label>
    <input type="number" name="edad3" placeholder="Escriba la edad" required>
    <br><br>
    <input type="submit" value="Calcular el promedio">
</form>
<hr>

<h2>Area de un triangulo </h2>
    <form method="POST" action="">
        <label> Base del triangulo:</label>
        <input type="number" name="base" placeholder="Valor de la base" required>
        <br><br>
        <label> Altura del triangulo:</label>
        <input type="number" name="altura" placeholder="Valor de la altura" required>
        <br><br>
        <input type="submit" value="Calcular el área del triángulo"
    </form>
<hr>

<h2>¿Cuál número es mayor? </h2>
<form method="POST" action="">
    <label> Numero 1:</label>
    <input type="number" name="num1" placeholder="Escriba un numero" required>
    <br><br>
    <label> Numero 2:</label>
    <input type="number" name="num2" placeholder="Escriba un numero" required>
    <br><br>
    <input type="submit" value="Ver cual es el mayor"
</form>

</body>
</html>

<?php
if(isset($_POST["base"]) && isset($_POST["altura"])) {
    $base = $_POST["base"];
    $altura = $_POST["altura"];

    $area = ($base * $altura) / 2;

    echo "<h3> El area del triangulo es: " . $area;
}

    elseif(isset($_POST["num1"]) && isset($_POST["num2"])){
        $num1 = $_POST["num1"];
        $num2 = $_POST["num2"];

        if($num1 > $num2){
            echo "El numero ". $num1 ." es mayor que ". $num2;
        }
        else{
            echo "El numero ". $num2 ." es mayor que ". $num1;
        }
    }
    elseif(isset($_POST['edad1']) && isset($_POST['edad2']) && isset($_POST['edad3'])){
        $edad1 = $_POST["edad1"];
        $edad2 = $_POST["edad2"];
        $edad3 = $_POST["edad3"];

        $promedio = ($edad1 + $edad2 + $edad3) / 2;

        echo "Promedio: " . $promedio . "<br>";
    }
