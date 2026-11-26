<?php

class utilizador {
    var $nome;
    var $email;
    var $palavraPasse;

    function autenticar($emailTestar, $palavraPasseTestar) {
        if ($this->email == $emailTestar && $this->palavraPasse == $palavraPasseTestar) {
            echo "Autenticação bem-sucedida.";
        } else {
            echo "Deu erro, Verifique o email e a palavra-passe.";
        }
    }

    function alterarPalavraPasse($AntigaPalavraPasse, $novaPalavraPasse, $confirmacaoPalavraPasseNova) {
        if ($AntigaPalavraPasse == $this -> palavrapasse){
            if($novaPalavraPasse == $confirmacaoPalavraPasseNova) {
                echo "<p> Palavra Passe alterada com sucesso"
            }

        }
        $this->palavraPasse = $novaPalavraPasse;
        echo "Palavra-passe alterada com sucesso.";
    }
}

    $utilizador1 = new utilizador();
    $utilizador1->nome = "Carlos Alves";
    $utilizador1->email = "a14714@oficina.pt";
    $utilizador1->palavraPasse = "12345678";
    $utilizador1->alterarPalavraPasse("87654321");
?>