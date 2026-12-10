<?php

declare(strict_types=1);

const URL_LIVRO = 'https://raw.githubusercontent.com/jeffersonchaves/txtbooks/refs/heads/master/alice_pt_br.txt';

const PERSONAGENS = [
    'Chapeleiro',
    'Coelho',
    'Gato',
    'Lagarta',
    'Duquesa',
    'Lebre',
    'Grifo',
    'Tartaruga',
];

function carregarLivro(string $url): string
{
    $conteudo = file_get_contents($url);

    if ($conteudo === false) {
        throw new RuntimeException("Não foi possível carregar o livro em: {$url}");
    }

    return mb_convert_encoding($conteudo, 'UTF-8', 'UTF-8');
}

function contarPersonagens(string $texto, array $personagens): array
{
    $contagem = [];

    foreach ($personagens as $personagem) {
        $contagem[$personagem] = mb_substr_count($texto, $personagem);
    }

    arsort($contagem);

    return $contagem;
}

function formatarLinha(string $nome, int $quantidade): string
{
    return sprintf(
        "|\t%s%s|",
        str_pad(mb_strtolower($nome), 20),
        str_pad(number_format($quantidade, 0, ',', '.'), 15)
    );
}

function exibirRanking(array $contagem): void
{
    foreach ($contagem as $nome => $quantidade) {
        echo formatarLinha($nome, $quantidade) . PHP_EOL;
    }
}

try {
    $livro = carregarLivro(URL_LIVRO);
    $contagem = contarPersonagens($livro, PERSONAGENS);
    exibirRanking($contagem);
} catch (RuntimeException $e) {
    fwrite(STDERR, $e->getMessage() . PHP_EOL);
    exit(1);
}
