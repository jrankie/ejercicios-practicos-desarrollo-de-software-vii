<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title> Formulario con 3 datos usando $_REQUEST</title>
</head>
<body>
    <h2>Formulario</h2>
    <form action="ej_frmRequest.php" method="post">
        <label>Nombre: <input type="text" name="nombre" required</label>
        <label>Email: <input type="email" name="email" required</label>
        <label>Edad: <input type="number" name="edad" required</label>
        <button type="submit">Enviar</button>
    </form>
    <hr>
</body>
</html>

<?php
