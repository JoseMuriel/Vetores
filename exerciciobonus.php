<?php

$cadastro = [
    [
        "nome" => "Quadros",
        "idade" => 16,
        "curso" => "Informática"
    ],
    [
        "nome" => "José",
        "idade" => 18,
        "curso" => "Informática"
    ],
    [
        "nome" => "Polaco",
        "idade" => 17,
        "curso" => "Informática"
    ]
];

echo "<h3>Cadastro de Alunos</h3>";

$maiorIdade = 0;
$nomeMaisVelho = "";

foreach ($cadastro as $pessoa) {
    
    echo "Nome: " . $pessoa["nome"] . "<br>";
    echo "Idade: " . $pessoa["idade"] . "<br>";
    echo "Curso: " . $pessoa["curso"] . "<br>";
    echo "<hr>";
    
    if ($pessoa["idade"] > $maiorIdade) {
        $maiorIdade = $pessoa["idade"];
        $nomeMaisVelho = $pessoa["nome"];
    }
}

echo "<h3>Aluno mais velho:</h3>";
echo $nomeMaisVelho . " (" . $maiorIdade . " anos)";

?>