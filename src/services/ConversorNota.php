<?php

namespace ScreenMatch\services;

use ScreenMatch\models\{IAvaliavel};

class ConversorNota {

    public function converte(IAvaliavel $avaliavel) : float {
        $nota = $avaliavel->media();
        return round($nota) / 2;
    }

}