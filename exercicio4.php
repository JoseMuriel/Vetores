<?php

$alunos = [
    ["nome" => "Quadros", "nota" => 5.5],
    ["nome" => "José", "nota" => 10.0],
    ["nome" => "Polaco", "nota" => 7.2]
];

echo "<h3>Alunos:</h3>";

$somaNotas = 0;
$maiorNota = 0;
$melhorAluno = "";

foreach ($alunos as $aluno) {
    echo "Nome: " . $aluno["nome"] . " - Nota: " . $aluno["nota"] . "<br>";
    
    $somaNotas += $aluno["nota"];
    
    if ($aluno["nota"] > $maiorNota) {
        $maiorNota = $aluno["nota"];
        $melhorAluno = $aluno["nome"];
    }
}

$media = $somaNotas / count($alunos);

echo "<hr>";
echo "Média das notas: " . number_format($media, 2) . "<br>";
echo "Maior nota: " . $maiorNota . "<br>";
echo "Aluno com maior nota: " . $melhorAluno;

?>