<?php

$frutas = ["Manga", "Kiwi", "Amora", "Abacate", "Goiaba"];

echo "<h2>Lista de Frutas:</h2>";

foreach ($frutas as $fruta) {
    echo $fruta . "<br><br>";
}

$frutas[] = "Pêra";

echo "<h2>Lista 100% Atualizada:</h2>";

foreach ($frutas as $fruta) {
    echo $fruta . "<br><br>";
}

?>