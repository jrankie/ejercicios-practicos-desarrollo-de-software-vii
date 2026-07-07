<?php
$count=0;

echo '<dt> Proceso de suma:';

$i = 1;
$total = 0;

while ($i < 5) {
    $total +=$i ;
    echo "<dd> Iteracion No. $i, Total es $total </dd>";
    $i++;
}
echo "<dd> Total final para la suma: $total </dd>";