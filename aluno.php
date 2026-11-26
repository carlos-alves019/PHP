<?php
class Aluno {
    var $nome;
    var $nota1;
    var $nota2;

    function calcularMedia() {
        $this->nota1 + $this->nota2 / 2;
    }

    function verificarAprovacao() {
        if ($this->calcularMedia() >= 9.5) {
            echo "Aprovado";
        } else {
            echo "Reprovado";
        }
    }
}
$aluno1 = new Aluno();
$aluno1->nome = "Leandro";
$aluno1->nota1 = 20
$aluno1->nota2 = 5
$aluno1->verificarAprovacao();
?>
