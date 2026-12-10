<?php
function limparEspacos(string $texto): string {
    return preg_replace('/\s+/', '', $texto);
}

function primeiroNome(string $texto): string {
    $partes = preg_split('/\s+/', trim($texto));
    return $partes[0];
}

$entrada = trim(readline("Qual é o seu nome completo? "));
$semEspacos = limparEspacos($entrada);

$resultado = [
    "Nome digitado"          => $entrada,
    "Sem espaços"            => $semEspacos,
    "Total de caracteres"    => mb_strlen($semEspacos),
    "Em MAIÚSCULAS"          => mb_strtoupper($entrada),
    "Em minúsculas"          => mb_strtolower($entrada),
    "Primeiro nome"          => primeiroNome($entrada),
    "Trocando A por @"       => str_ireplace("a", "@", $entrada),
];

echo PHP_EOL;
foreach ($resultado as $titulo => $valor) {
    printf("%-22s: %s\n", $titulo, $valor);
}
