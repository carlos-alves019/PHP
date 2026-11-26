<?php

class Livro {
    var $titulo;
    var $autor;
    var $numPaginas;

    function mostrarDetalhes() {
        echo "<p>Livro: $this->titulo, Autor: $this->autor, Páginas: $this->numPaginas</p>";
    }
}


$livro1 = new Livro;
$livro1->titulo = "Os Maias";
$livro1->autor = "Eça de Queirós";
$livro1->numPaginas = 468;

$livro1->mostrarDetalhes();

?>
