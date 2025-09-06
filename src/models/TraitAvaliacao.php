<?php

namespace ScreenMatch\models;

use ScreenMatch\errors\{NotaInvalidaException};

trait TraitAvaliacao {

    private int $totalNotas = 0;
    private float $somaNotas = 0;

    /**
     * @throws InvalidArgumentException Se a nota for negativa ou maior que 10
     */
    public function avaliar(float $nota) : void {
        if ($nota < 0 || $nota > 10)
            throw new NotaInvalidaException();
        $this->totalNotas += 1;
        $this->somaNotas += $nota;
    }

    public function media() : float {
        return $this->totalNotas > 0 ? $this->somaNotas / $this->totalNotas : 0;
    }

}