<?php
$numero = 7;

if ($numero % 2 ==0) { // faltou o parênteses e mais um "="
    echo $numero . " é par"; // faltava separar a frase da variável
} else {
    echo $numero . " é impar";
} // Falta as chaves
?>