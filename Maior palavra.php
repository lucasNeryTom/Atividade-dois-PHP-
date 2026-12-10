<?php

$url = 'https://raw.githubusercontent.com/jeffersonchaves/txtbooks/refs/heads/master/alice_pt_br.txt';

$livro = file_get_contents($url);

if ($livro === false) {
    exit("Erro ao carregar o livro.\n");
}

preg_match_all('/\p{L}+/u', $livro, $matches);

$maior = '';

foreach ($matches[0] as $palavra) {
    if (mb_strlen($palavra) > mb_strlen($maior)) {
        $maior = $palavra;
    }
}

printf("Maior palavra: %s (%d letras)\n", $maior, mb_strlen($maior));
