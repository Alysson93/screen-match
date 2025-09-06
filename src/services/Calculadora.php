<?php

namespace ScreenMatch\services;

use ScreenMatch\models\{Titulo};

class Calculadora {

    private int $duracaoMaratona = 0;

    public function inclui(Titulo $titulo) : void {
        $duracao += $titulo->duracaoTotalEmMinutos();
    }

    public function getDuracaoMaratona() {
        return $duracaoMaratona;
    }

}