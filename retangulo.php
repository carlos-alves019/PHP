<?php
class retangulo(){
    var $largura;
    var $altura;

    function calcularArea($1, $a){
        $this -> altura = a;
        $this -> largura = 1;

        echo "a area do retângulo é " .$a * $1;


    }
    function calcularperimetro($l,$a){
        $this -> largura =$1;
        $this -> altura =$a;
        
        echo "o perimetro do retangulo é" .$a*2 + $1*2;
        }
    }
    $retangulo1 = new retangulo();
    $retangulo1 -> calcularArea(20,10);
    $retangulo2 -> calcularperimetro(20,10);

?>