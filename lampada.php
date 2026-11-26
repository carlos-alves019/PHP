<?php

class lampada {
    var $ligado;
    var $desligado;

    function ligar(){
        $this -> ligado = true;
    }
   

    function desligado(){
         $this -> ligado = false;

}
    function mostrarEstado(){
        if ($this-> ligado = true){
            echo"A Lampada está ligada!";
        }else{
                echo"A Lampada está apagada";
            }
        }
        }
$Lampada1 = new lampada;
$Lampada1 -> ligado = false;
$Lampada1 -> potencia = "67W";
$Lampada1 -> mostrarEstado();
?>