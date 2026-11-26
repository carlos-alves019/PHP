<?php
class calculadora {
    var $ultimoResultado;

    function somar($num1, $num2) {
        $this->ultimoResultado = $num1 + $num2;
        echo "Ultimo resultado é {$this->ultimoResultado}<p>";
    }

    function subtrair($num1, $num2) {
        $this->ultimoResultado = $num1 - $num2;
    }

    function multiplicar($num1, $num2) {
        $this->ultimoResultado = $num1 * $num2;
        echo "Ultimo resultado é {$this->ultimoResultado}<p>";
    }

    function dividir($num1, $num2) {
        if ($num2 != 0) {
            $this->ultimoResultado = $num1 / $num2;
            echo "Ultimo resultado é {$this->ultimoResultado}<p>";
        }
    }
}

$calculo1 = new calculadora();
$calculo1->somar(10, 5);
$calculo1->subtrair(10, 5);
$calculo1->multiplicar(10, 5);
$calculo1->dividir(10, 5);
?>