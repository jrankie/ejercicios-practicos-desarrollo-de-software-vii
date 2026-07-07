<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Formulario</title>
</head>
<body>
<h1>Formulario</h1>
    <form method="POST" action=""> <!--Se usa para llamar a algun archivo .php
        (en caso de que el fichero en el que hacemos el form sea exclusivamente HTML.)-->

        <label> Numero 1:</label>
        <input type="number" name="num1" placeholder="Escriba numero entero"required>
        <br><br>
        <label> Numero 2:</label>
        <input type="number" name="num2" placeholder="Escriba numero entero" required>
        <br><br>
        <input type="submit" value="Sumar">

    </form>
</body>
</html>

<?php
    if (isset($_POST['num1']) && isset($_POST['num2'])) {
        $num1=$_POST['num1'];
        $num2=$_POST['num2'];
        echo"<br>";

        echo "Resultado: " . $num1. " + " . $num2. " = ". $num1 + $num2; //Se imprime la suma
    }
?>