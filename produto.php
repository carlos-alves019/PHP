<?php
    class Produto {
        var $nome;
        var $preco;
        var $stock;


        function adicionarStock($quantidade){
            $this -> $stock += $quantidade;

        }

        function removerStock($quantidade){
            if ($this -> $stock -= $quantidade;) {
                echo "Não há stock suficiente, a quantidade em stock é" .$this->stock;
            }

        function aplicarDesconto($percentagem){
            $this->preco -= $this->preco * ($percentagem / 100);
        }
    }

        function mostrarEstado(){
            echo 
        }
    }
$produto1 = new Produto;
$produto1 -> stock = 56969;
$produto1 -> preco = 1;
$produto1 -> nome = "Borracha";
$produto1 -> adicionarStock(100);
$produto1 -> removerStock(88);
$produto1 -> aplicarDesconto(25);


?>