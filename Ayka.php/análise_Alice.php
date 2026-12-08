<?php

//--------PARTE 1---------;
//questão 1;
$nome = 'Jonas Daniel Varela Morinigo';
$nomeSemEspacos = str_replace(' ', '', $nome);
$quantidadeCaracteres = mb_strlen($nomeSemEspacos, 'UTF-8');

print '1 - ' . $nome . ' tem ' . $quantidadeCaracteres . ' caracteres, desconsiderando os espaços.' . "\n";
//questão 2;
print '2 - ' . strtoupper($nome) . "\n";
//questão 3;
print '3 - ' . strtolower($nome) . "\n";
//questão 4;
$partesNome = explode(' ', $nome);
print '4 - ' . $partesNome[0] . "\n";
//questão 5;
print '5 - ' . str_replace('a', '@', $nome) . "\n";



//---------PARTE 2----------;
$url = 'https://raw.githubusercontent.com/';

$livro = file_get_contents($url);

if ($livro !== false) {
}
//questão 6;
$tamanhoBytes = strlen($livro);
$tamanhoCaracteres = mb_strlen($livro, 'UTF-8');

print '6 - O livro tem ' . $tamanhoBytes . ' bytes e ' . $tamanhoCaracteres . ' caracteres.' . "\n";
//questão 7;
print '7 - A quantidade é diferente porque letras com acento e símbolos especiais ocupam mais bytes do que letras comuns.' . "\n";
//questão 8;
$quantidadeLinhas = substr_count($livro, "\n") + 1;

print '8 - O livro possui ' . $quantidadeLinhas . ' linhas.' . "\n";
