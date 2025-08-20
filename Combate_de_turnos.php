<?php

class Personaje
{
    public $personaje;
    public $ataqueMaximo;
    public $ataqueMinimo;
    public $vida;
    public $evasion;
    public $perdioTurno;
    

     public function __construct($personaje, $ataqueMaximo,  $ataqueMinimo, $vida, $evasion ){
        $this->personaje = $personaje;
        $this->ataqueMaximo = $ataqueMaximo;
        $this->ataqueMinimo = $ataqueMinimo;
        $this->vida = $vida;
        $this->evasion = $evasion;
    }

    
    public function atacar($rival){
        if ($this->perdioTurno){
            echo "{$this->personaje} acaba de recibir el maximo daño pierde su turno"."\n";
            return;
        }
            $ataque = rand($this->ataqueMinimo, $this->ataqueMaximo);
            echo "{$this->personaje} ataca a {$rival->personaje} y causa $ataque de daño"."\n";
                $rival->vida -= $ataque;
    }
    public function evadir($rival){            
            if (rand(1, 25) <= $rival->evasion){
    }        
        $ataque = rand($this->ataqueMinimo, $this->ataqueMaximo);
        $rival->vida -= $ataque;

        if ($ataque == $this->ataqueMaximo){
                $rival->perdioTurno = 1;
                echo "{$this->personaje} pierde su turno porque a recibido el daño maximo"."\n";
                 } else {
            echo "{$this->personaje} le hizo $ataque de daño a {$rival->nombre}.\n";
        }
    }
}
 //Vidas
$vidaDeadpool = (int)readline("Ingrese vida inicial de Deadpool: ");
$vidaWolverine = (int)readline("Ingrese vida inicial de Wolverine: ");

//objetos
$deadpool = new Personaje("Deadpool", 100, 10, $vidaDeadpool, 25);
$wolverine = new Personaje("Wolverine", 120, 10, $vidaWolverine, 20);


echo "\n¡La batalla comienza entre Deadpool y Wolverine!\n";
echo "----------------------------------------\n";

   while ($deadpool->vida > 0 && $wolverine->vida > 0) {
        
        echo "\nTurno $turno\n";

    $deadpool->atacar($wolverine);
    echo "Vida de Deadpool: {$deadpool->vida} -- Vida de Wolverine: {$wolverine->vida}\n";
    if ($wolverine->vida <= 0) 
        
    break;

    $wolverine->atacar($deadpool);
    echo "Vida de Deadpool: {$deadpool->vida} -- Vida de Wolverine: {$wolverine->vida}\n";

    $turno ++;
    sleep (1);

}

    echo "\n----------Fin del encuentro\n------------";
    if ($deadpool->vida <= 0) {
    echo "Wolverine ganó la batalla!\n";
    } else {
    echo "Deadpool ganó la batalla!\n";
}
