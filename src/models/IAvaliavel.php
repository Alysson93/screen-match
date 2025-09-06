<?php

namespace ScreenMatch\models;

interface IAvaliavel {
    public function avaliar(float $nota) : void;
    public function media() : float;
}