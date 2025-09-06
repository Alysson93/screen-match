<?php

require_once 'autoload.php';

use ScreenMatch\views\{
    ConsoleTela
};

$ct = new ConsoleTela();

echo "Bem vindo ao Screen Match!\n";
while (true) {
    echo "=== Selecione uma opção ==\n
    1 - Cadastrar filme\n
    2 - Exibir ficha técnica\n
    3 - Avaliar filme\n
    4 - Sair\n";
    $opcao = readline("Digite sua opção aqui: ");
    switch($opcao) {
        case ("1"):
            $ct->vw_cadastrar(); break;
        case ("2"):
            $ct->vw_exibirFichaTecnica(); break;
        case ("3"):
           $ct->vw_avaliar(); break;
        case ("4"):
            break 2;
        default:
            echo "Opção inválida"; break;
    }
}

// $catalogo = json_encode($filmes);
// file_put_contents(__DIR__.'/catalogo.json', $catalogo); 
