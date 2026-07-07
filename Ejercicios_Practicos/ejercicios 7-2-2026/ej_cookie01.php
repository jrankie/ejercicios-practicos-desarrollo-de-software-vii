<?php

setcookie("usuario","ramon", time() + 3600, "/");
echo "<script>alert('Cookie creada exitosamente');</script>')";

/*Leer una cookie*/

if (isset($_COOKIE["usuario"])) {
    echo "Bienvenido, ".$_COOKIE["usuario"];
    echo "<br>";
}else{
    echo "No se encontro la cookie ";
}
