<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title> Triángulos </title>
</head>

    <body>
        <h1>Verificar el tipo de triángulooo</h1>
        <hr>

        <form method="POST" action="">
            <label>Lado 1:</label>
            <input type="number" name="lado1" placeholder="Valor del lado 1">
            <br><br>
            <label>Lado 3:</label>
            <input type="number" name="lado2" placeholder="Valor del lado 2">
            <br><br>
            <label>Lado 3:</label>
            <input type="number" name="lado3" placeholder="Valor del lado 3">
            <br><br>
            <input type="submit" name="enviar" value="Comprobar">
            <br><br>


        </form>

    </body>
</html>


<?php
    if(isset($_POST["lado1"]) && isset($_POST["lado2"]) && isset($_POST["lado3"])){

        $lado1 = $_POST["lado1"];
        $lado2 = $_POST["lado2"];
        $lado3 = $_POST["lado3"];


            if($lado1==$lado2 && $lado1==$lado3){
                echo"Es un triangulo Equilatero";
            }
            elseif(($lado1==$lado3)!=$lado2 || ($lado3==$lado2)!=$lado1 || ($lado2==$lado1)!=$lado3){

                echo"Es un triangulo Isosceles";

            }elseif($lado1!=$lado2 && $lado1!=$lado3 && $lado2!=$lado3){
                echo"Es un triangulo Escaleno";
            }
            else
                echo"no es un triangulo";




    }
?>