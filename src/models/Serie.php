<?php

namespace ScreenMatch\models;

class Serie extends Titulo {

    public function __construct(
        string $nome, 
        int $anoDeLancamento, 
        EnumGenero $genero,
        public readonly int $numeroDeTemporadas,
        public readonly int $episodiosPorTemporada,
        public readonly int $minutosPorEpisodio
    ) {
        parent::__construct($nome, $anoDeLancamento, $genero);
    }

    public function duracaoTotalEmMinutos() : int { 
        return $numeroDeTemporadas * $episodiosPorTemporada * $minutosPorEpisodio; 
    }

}