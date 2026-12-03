<?php

//parte 1;
//questão 1;
$nome = 'Jonas Daniel Varela Morinigo';
$nomeSemEspacos = str_replace(' ', '', $nome);
$quantidadeCaracteres = mb_strlen($nomeSemEspacos, 'UTF-8');

print '1 - ' . $nome . ' tem ' . $quantidadeCaracteres . ' caracteres, desconsiderando os espaços.' . "\n";

//questão 2;
print '2 - ' . strtoupper($nome) . "\n";
