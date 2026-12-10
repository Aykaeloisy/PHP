<?php

//--------PARTE 1---------;
//questão 1;
$nome = 'Jonas Daniel Varela Morinigo';
$nomeSemEspacos = str_replace(' ', '', $nome);
$quantidadeCaracteres = mb_strlen($nomeSemEspacos, 'UTF-8');

print '1 - ' . $nome . ' tem ' . $quantidadeCaracteres . ' caracteres, desconsiderando os espaços.' . "\n\n";
//questão 2;
print '2 - ' . strtoupper($nome) . "\n\n";
//questão 3;
print '3 - ' . strtolower($nome) . "\n\n";
//questão 4;
$partesNome = explode(' ', $nome);
print '4 - ' . $partesNome[0] . "\n\n";
//questão 5;
print '5 - ' . str_replace('a', '@', $nome) . "\n\n";



//---------PARTE 2----------;
$url = 'https://raw.githubusercontent.com/jeffersonchaves/txtbooks/refs/heads/master/alice_pt_br.txt?utm_source=chatgpt.com';

$livro = file_get_contents($url);

if ($livro !== false) {

//questão 6;
$tamanhoBytes = strlen($livro);
$tamanhoCaracteres = mb_strlen($livro, 'UTF-8');

print '6 - O livro tem ' . $tamanhoBytes . ' bytes e ' . $tamanhoCaracteres . ' caracteres.' . "\n\n";
//questão 7;
print '7 - A quantidade é diferente porque letras com acento e símbolos especiais ocupam mais bytes do que letras comuns.' . "\n\n";
//questão 8;
$quantidadeLinhas = substr_count($livro, "\n") + 1;

print '8 - O livro possui ' . $quantidadeLinhas . ' linhas.' . "\n\n";
//questão 9;
$vezesAlice = substr_count($livro, 'Alice');

print '9 - "Alice" aparece ' . $vezesAlice . ' vezes.' . "\n\n";
//questão 10;
//a)
$aliceMinusculaOriginal = substr_count($livro, 'alice');
print '10a - "alice" (minúscula no texto original) aparece ' . $aliceMinusculaOriginal . ' vezes.' . "\n\n";

//b)
$livroMinusculo = mb_strtolower($livro, 'UTF-8');
$aliceMinusculaConvertida = substr_count($livroMinusculo, 'alice');
print '10b - "alice" (após converter o texto para minúsculas) aparece ' . $aliceMinusculaConvertida . ' vezes.' . "\n\n";
//O que mudou entre os resultados e por quê?;
print '10a (Explicação) - No teste da questão a, código procura apenas por "alice" (tudo minúsculo), mas no livro o nome está escrito "Alice"' . "\n";
print'(com A maiúsculo), então ele não encontra nada.' . "\n\n";
print '10b (Explicação) - Já no teste da questão b, o texto inteiro é transformado em letras minúsculas antes da busca.' . "\n";
print'Assim, todo "Alice" vira "alice" e o código consegue contar TODAS as vezes que o nome aparece.' . "\n\n";
//questão 11;
$sufixoMente = substr_count($livroMinusculo, 'mente');
print '11 - O sufixo "mente" aparece ' . $sufixoMente . ' vezes.' . "\n\n";
//questão 12;
$palavras = ['rei', 'gato', 'a'];

foreach ($palavras as $palavra) {
    $contagemSubstr = substr_count($livroMinusculo, $palavra);
    $contagemRegex = preg_match_all('/\b' . $palavra . '\b/u', $livroMinusculo);

    print '12 - Palavra "' . $palavra . '": substr_count() = ' . $contagemSubstr . ' | preg_match_all() = ' . $contagemRegex . "\n\n";
}

print '12 (Explicação) - O substr_count() conta qualquer pedaço de texto igual à palavra, mesmo dentro de outras palavras' . "\n";
print '(ex: "rei" em "rainha" ou "a" em "casa"). Já o preg_match_all() com \b conta apenas a palavra isolada.' . "\n\n";
//questão 13;
$personagens = ['Chapeleiro', 'Coelho', 'Gato', 'Lagarta','Duquesa', 'Lebre', 'Grifo', 'Tartaruga'];

$contagemPersonagens = [];

foreach ($personagens as $personagem) {
    $contagemPersonagens[$personagem] = substr_count($livro, $personagem);
}
arsort($contagemPersonagens);

print "13 - Citações por personagem:\n\n";
print str_pad("Personagem", 15) . " | " . str_pad("Citações", 10, " ", STR_PAD_LEFT) . "\n";
print str_repeat("-", 28) . "\n";

foreach ($contagemPersonagens as $personagem => $quantidade) {
    $colunaNome = str_pad($personagem, 15);
    $colunaQtd = str_pad(number_format($quantidade, 0, ',', '.'), 10, " ", STR_PAD_LEFT) . "\n";
    print $colunaNome . " | " . $colunaQtd;
}

}
