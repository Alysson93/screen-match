<?php

namespace ScreenMatch\repositories;

use ScreenMatch\errors\{NotaInvalidaException};

use ScreenMatch\models\{
    Filme, EnumGenero
};

class FilmeRepository {

    private $filmes = []; 

    public function cadastrar($nome, $genero, $ano, $duracao) {
        $this->filmes[] = new Filme($nome, $ano, EnumGenero::from($genero), $duracao);
    }

    public function avaliar($filme, $nota) {
        $indice = array_search($filme, $this->filmes);
        try {
            $this->filmes[$indice]->avaliar($nota);
        } catch(NotaInvalidaException $ex) {
            echo 'Um problema aconteceu: '.$ex->getMessage();
        }
    }

    public function buscaFilme($nome) {
        foreach($this->filmes as $filme) {
            if ($filme->nome == $nome) return $filme;
        }
        return false;
    }

}