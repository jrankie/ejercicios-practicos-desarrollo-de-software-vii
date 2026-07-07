
<!DOCTYPE HTML>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestor de PHP Formularios</title>
</head>
<body>
    <?php
        $name=$_POST["nombre"];
        $mail = $_POST["mail"];
        $comment = $_POST["comentario"];
        echo "<p> Muchas gracias por tus comentarios $name... </p>";
        echo "<p><i>$comment </i></p>";
        echo "<p>Te estaremos respondiendo a: $mail</p>";
    ?>
</body>
</html>