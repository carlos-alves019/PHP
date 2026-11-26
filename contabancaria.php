<?php

class ContaBancaria{

    var $titular;
    var $saldo;

    function depositar($valor){
        $this->saldo += $valor;
    }

    function levantar($valor){
        if($valor <= $this->saldo){
            $this->saldo -= $valor;
        } else {
            echo "VAI TRABALHAR!!!!!! {$valor}€. Saldo atual: {$this->saldo}€.";
            echo "<p>";
        }
    }

    function mostrarSaldo(){
        echo "O saldo atual da conta {$this->titular} é: {$this->saldo}€.";
    }
}

    $conta1 = new ContaBancaria();
    $conta1->titular = "Leandro Osório";
    $conta1->saldo = 1;
    $conta1->depositar(5);
    $conta1->levantar(200);
    $conta1->mostrarSaldo();
?>