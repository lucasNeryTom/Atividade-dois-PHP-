<?php

$url = 'https://raw.githubusercontent.com/jeffersonchaves/txtbooks/refs/heads/master/alice_pt_br.txt';

$livro = file_get_contents($url);

if ($livro === false) {
    exit("Erro ao carregar o livro.\n");
}

$exclamacoes = mb_substr_count($livro, '!');
$interrogacoes = mb_substr_count($livro, '?');

echo "Pontos de exclamação: " . number_format($exclamacoes, 0, ',', '.') . PHP_EOL;
echo "Pontos de interrogação: " . number_format($interrogacoes, 0, ',', '.') . PHP_EOL;

if ($exclamacoes > $interrogacoes) {
    echo "O livro é mais exclamativo." . PHP_EOL;
} elseif ($interrogacoes > $exclamacoes) {
    echo "O livro é mais interrogativo." . PHP_EOL;
} else {
    echo "O livro tem a mesma quantidade de ambos." . PHP_EOL;
}
