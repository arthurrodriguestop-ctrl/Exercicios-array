<?php

function calcular($n1, $n2, $operador) {

    if ($operador == "+") {
        return $n1 + $n2;
    }

    if ($operador == "-") {
        return $n1 - $n2;
    }

    if ($operador == "*") {
        return $n1 * $n2;
    }

    if ($operador == "/") {
        return $n1 / $n2;
    }

}

$n1 = 26;
$n2 = 10;
$operador = "*";

echo "Resultado: " . calcular($n1, $n2, $operador);

?>