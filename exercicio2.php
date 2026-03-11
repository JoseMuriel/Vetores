<?php

$numeros = [7, 15, 19, 67, 81];

echo "<h3>Números:</h3>";
foreach ($numeros as $num) {
    echo $num . "<br>";
}

unset($numeros[2]);

echo "<h3>Números Sem o Terceiro Elemento:</h3>";

echo "Quantidade de elementos: " . count($numeros) . "<br><br>";

foreach ($numeros as $num) {
    echo $num . "<br>";
}

?>