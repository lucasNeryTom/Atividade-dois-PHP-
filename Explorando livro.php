<?php
$livro = file_get_contents("https://raw.githubusercontent.com/jeffersonchaves/txtbooks/refs/heads/master/alice_pt_br.txt?utm_source=chatgpt.com");
mb_convert_encoding($livro, "UTF-8", "UTF-8");

$bytes = strlen($livro);
$caracteres = mb_strlen($livro);
$linhas = substr_count($livro, "\n");
$alice = substr_count($livro, "Alice");

echo $livro;

print "O livro tem $bytes bytes e $caracteres caracteres e $linhas linhas\n\n";
print "O nome 'Alice' aparece $alice vezes\n\n\n\n";

print "TESTES AVULSOS: \n\n";

print "O nome 'Alice' (em minusculo) aparece " . substr_count($livro, "alice") . " vezes";

$livro = strtolower($livro);

print "\n\nMas quando o livro está totalmente em letras minúsculas o nome Alice(em minúsculo) aparece " . substr_count($livro, "alice") . " vezes";
