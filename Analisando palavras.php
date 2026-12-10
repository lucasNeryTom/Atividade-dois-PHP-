<?php
const URL_LIVRO = "https://raw.githubusercontent.com/jeffersonchaves/txtbooks/refs/heads/master/alice_pt_br.txt";

function carregarLivro(string $url): string {
    $texto = @file_get_contents($url);
    if ($texto === false) {
        exit("Não foi possível baixar o livro.\n");
    }
    return mb_convert_encoding($texto, "UTF-8", "UTF-8");
}

function contarPalavraInteira(string $texto, string $palavra): int {
    $padrao = '/\b' . preg_quote($palavra, '/') . '\b/u';
    return preg_match_all($padrao, $texto);
}

function contarTerminadasEm(string $texto, string $sufixo): int {
    $padrao = '/\b\p{L}+' . preg_quote($sufixo, '/') . '\b/u';
    return preg_match_all($padrao, $texto);
}

$livro = carregarLivro(URL_LIVRO);

$estatisticas = [
    "Bytes"      => strlen($livro),
    "Caracteres" => mb_strlen($livro),
    "Linhas"     => substr_count($livro, "\n") + 1,
];

foreach ($estatisticas as $nome => $valor) {
    printf("%-12s: %s\n", $nome, number_format($valor, 0, ',', '.'));
}

$livro = mb_strtolower($livro);

printf("\nPalavras terminadas em 'mente': %d\n\n", contarTerminadasEm($livro, "mente"));

foreach (["rei", "gato", "a"] as $palavra) {
    $simples = substr_count($livro, $palavra);
    $inteira = contarPalavraInteira($livro, $palavra);

    printf("'%s' -> substr_count: %d | palavra inteira (regex): %d\n",
        $palavra, $simples, $inteira);
}
