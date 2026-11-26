<?php

class Automovel {
var $numero_portas;
var $modelo;
var $ano;
var $marca;
var $cor;
var $portas_fechadas;
var $travao_mao;
var $movimento;

function abrir_portas(){

if($this-> portas_fechadas == false){


$this-> portas_fechadas = true;

}
else{
    echo"<p> As portas estão abertas </p>"

}

}


function travao_mao(){

if($this-> travao_mao == false){


$this-> travao_mao = true;

}
else{
    echo"<p> O Travão não foi puxado </p>"

}

}

function movimento(){

if($this-> movimento == false){


$this-> movimento = true;

}
else{
    echo"<p> esta parado </p>"

}

}

function Destravado(){

if($this-> travao_mao == false){


$this-> travao_mao = true;

}
else{
    echo"<p> esta destravado</p>"

}

}

}




$carro1 = new Automovel;
$carro2 = new Automovel;

$carro1 -> abrir_portas();
$carro2 -> movimento();


?>
