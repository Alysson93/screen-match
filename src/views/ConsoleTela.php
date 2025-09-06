<?php

namespace ScreenMatch\views;

use ScreenMatch\repositories\{
    FilmeRepository
};

class ConsoleTela {

    private readonly FilmeRepository $repository;

    public function __construct() {
        $this->repository = new FilmeRepository();
    }

    function vw_cadastrar() {
        $nome = readline("Nome do filme: ");
        $genero = readline("Gênero: ");
        $anoDeLancamento = readline("Ano de lançamento: ");
        $duracao = readline("Duração do filme em minutos: ");
        $this->repository->cadastrar($nome, $genero, $anoDeLancamento, $duracao);
    }

    function vw_exibirFichaTecnica() {
        $nome = readline('Nome do filme: ');
        $filme = $this->repository->buscaFilme($nome);
        if (! $filme) {
            echo "Este filme não existe.\n";
        } else {
            foreach($filme->exibirFichaTecnica() as $key => $value) {
                echo "$key => $value\n";
            }
        }
    }

    function vw_avaliar() {
        $nome = readline('Nome do filme: ');
        $filme = $this->repository->buscaFilme($nome);
        if (! $filme) {
            echo "Este filme não existe.\n";
        } else {
            $nota = readline('De 0 a 10, qual a sua avaliação? ');
            $this->repository->avaliar($filme, $nota);
        }
    }

}
