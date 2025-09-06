<?php

namespace ScreenMatch\models;

class Episodio implements IAvaliavel {

    use TraitAvaliacao;

    public function __construct(
        public readonly Serie $serie,
        public readonly string $nome,
        public readonly int $numero
    ) {}

}