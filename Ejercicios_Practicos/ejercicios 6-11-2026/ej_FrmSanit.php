<?php
$nombre = "<script>Ana</script>  ";
$nombre = strip_tags($nombre); //Quita HTML
$nombre = trim($nombre); //Quita los espacios
$nombre = htmlspecialchars($nombre);
echo $nombre; //dato limpio
