
<?php
$number = 3;
$letter = "B";
echo match ($number) {
    1 => 'Number is One <br>', //Todo finaliza en coma, no en ;
    2 => 'Number is Two <br>',
    3 => 'Number is Trhee <br>',
    default => 'Number is Unrecognized <br>'
};

echo match ($letter) {
    'A' => 'La letra es A <br>', //Todo finaliza en coma, no en ;
    'B' => 'La letra es B <br>',
    'C' => 'La letra es C <br>',
    default => 'Number is Unrecognized <br>'
};