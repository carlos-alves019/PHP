<?php

class cao {
    var $nome;
    var $raca;
    var $idade;

    function latir(){
        echo"au au<p>!";
    }

    function fazerAniversario($valor){
        $this -> idade +=1;
    }

    function mostrarIdade(){
        echo"O cao {$this->nome} tem {$this->idade} anos";
    }
}

$cao1 = new cao();
$cao1-> nome = "Lili";
$cao1-> raca = "Rottweiler";
$cao1-> idade = 5;
$cao1-> latir();    
$cao1-> mostrarIdade();
$cao1-> fazerAniversario(2);

?>