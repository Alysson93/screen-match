<?php

namespace ScreenMatch\models;

abstract class Titulo implements IAvaliavel {

    use TraitAvaliacao;

    public function __construct(
        public readonly string $nome, 
        public readonly int $anoDeLancamento, 
        public readonly EnumGenero $genero
    ) {}

    public function exibirFichaTecnica() {
        return [
            "Nome" => $this->nome,
            "Gênero" => $this->genero->name,
            "Ano de lançamento" => $this->anoDeLancamento,
            "Nota" => $this->media(),
            "Total de avaliações" => $this->totalNotas
        ];
    }

    abstract public function duracaoTotalEmMinutos() : int;

}
