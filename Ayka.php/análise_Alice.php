<?php

$nome = 'Jonas Daniel Varela Morinigo';
$nomeSemEspacos = str_replace(' ', '', $nome);
$quantidadeCaracteres = mb_strlen($nomeSemEspacos, 'UTF-8');

print $nome . ' tem ' . $quantidadeCaracteres . ' caracteres, desconsiderando os espaços.' . "\n";

