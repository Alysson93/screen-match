<?php

namespace ScreenMatch\models;

class Filme extends Titulo {

    public function __construct(
        string $nome, 
        int $anoDeLancamento, 
        EnumGenero $genero,
        public readonly int $duracaoEmMinutos
    ) {
        parent::__construct($nome, $anoDeLancamento, $genero);
    }

    public function duracaoTotalEmMinutos() : int { return $duracaoEmMinutos; }

}
