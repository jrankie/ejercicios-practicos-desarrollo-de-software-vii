<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>aaaa</title>
</head>
<body>
<div style="text-align: center; border-color: goldenrod;border-style: solid;">
    <h2>Formulario de Registro Nuevo Estudiante</h2>

    <form name="formulario" action="ej_form01.php" method="post" autocomplete="off">
        Usuario: &nbsp <input type="text" name="nombre" placeholder="nombre apellido" id="nombre" ><br><br>
        Cedula: &nbsp <input type="text" name="cedula" placeholder="numero de cedula" id="cedula" ><br><br>
        e-mail: &nbsp <input type="email" name="email" placeholder="correo electronico" id="email" ><br><br>
        <p> <input type="submit" value="Enviar"> </p>
    </form>
    <?php
    if(isset($_POST["nombre"])&&isset($_POST["cedula"])&&isset($_POST["email"])){
        $nombre = $_POST["nombre"];
        $cedula = $_POST["cedula"];
        $email = $_POST["email"];
        echo "El nuevo usuario se llama $nombre con CIP $cedula. Contactar en: $email";
    } else {
        echo '<scrip language="javascript"> alert ("No se han recibido los datos"); </script>';
    }

    ?>

</div>

</body>

</html>