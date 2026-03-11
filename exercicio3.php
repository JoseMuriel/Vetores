<?php

$produto = [
    "nome" => "Coca-Cola retornável",
    "preco" => 7.50,
    "estoque" => 67
];

echo "<h3>Dados do Produto:</h3>";

echo "Nome do produto: " . $produto["nome"] . "<br><br>";

foreach ($produto as $chave => $valor) {
    echo $chave . ": " . $valor . "<br>";
}

?>