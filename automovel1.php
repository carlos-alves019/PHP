<?php 
class Automovel { 
    private $portas_fechadas; 
    private $travao_mao; 
    private $movimento; 
    private $combustivel; 
    private $lugares; 
    private $ano; 
 
    public function __construct($anoa, $lugaresa, $combustivela)
    {
        $this->setAno($anoa);
        $this->setLugares($lugaresa);
        $this->setCombustivel($combustivela);
    }


    // Ano 
    public function setAno($a){ 
        $this->ano = $a; 
    } 
    public function getAno() { 
        return $this->ano; 
    } 

    // Portas Fechadas 
    public function setPortas($p){ 
        $this->portas_fechadas = $p; 
    } 
    public function getPortas() { 
        return $this->portas_fechadas; 
    } 

    // Travão 
    public function setTravao($t){ 
        $this->travao_mao = $t; 
    } 
    public function getTravao() { 
        return $this->travao_mao; 
    } 

    // Lugares 
    public function setLugares($l){ 
        $this->lugares = $l; 
    } 
    public function getLugares() { 
        return $this->lugares; 
    } 

    // Movimento 
    public function setMovimento($m){ 
        $this->movimento = $m; 
    } 
    public function getMovimento() { 
        return $this->movimento;
    } 

    public function iniciarMovimento() { 
        if ($this->travao_mao == false && $this->portas_fechadas == true && $this->combustivel > 0) { 
            $this->movimento = true; 
            echo "<br>O carro está em movimento"; 
        } elseif ($this->travao_mao == true) { 
            echo "<br>O carro não pode andar pois o travão de mão está puxado"; 
        } elseif ($this->portas_fechadas == false) { 
            echo "<br>As portas estão abertas, o carro não pode andar"; 
        } elseif ($this->combustivel == 0) { // Corrigido: == em vez de =
            echo "<br>O carro está sem combustivel, o carro não pode andar zé"; 
        } else { 
            echo "<br>O carro pode andar!"; 
        } 
    } 

    public function pararMovimento() { 
        if ($this->movimento == true) {
            $this->movimento = false;
            $this->travao_mao = true;
            echo "<br>O carro parou e o travão de mão foi puxado"; 
        } else { 
            echo "<br>O carro já estava parado"; 
        } 
    }

    // Combustível 
    public function setCombustivel($c){ 
        $this->combustivel = $c; 
    } 
    public function getCombustivel() { 
        return $this->combustivel;
    } 
} 


$carro1 = new Automovel(); 
echo "o numero de portas de carro é: " .$carro1->getLugares();
echo"<p>";
echo"O carrp tem: " .$carro1->getCombustivel() ."Litros de combustível";
echo"<p>";


$carro1->setAno("2020"); 
echo "O ano do carro é: " . $carro1->getAno(); 
$carro1->setPortas(false);
$carro1->setTravao(true);
$carro1->setCombustivel(0);

$carro1->iniciarMovimento(); 

$carro1->setCombustivel(50); 
$carro1->iniciarMovimento(); 

$carro1->setPortas(true); 
$carro1->iniciarMovimento(); 

$carro1->setTravao(false); 
$carro1->iniciarMovimento();

$carro1->pararMovimento(); 
?>
