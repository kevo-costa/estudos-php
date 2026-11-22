<?php

namespace Kevin\Cursos\Controller;

class Inicio implements InterfaceControladoraRequisicao
{

    public function processaRequisicao(): void
    {
        $titulo = "Gerenciador de Cursos";
        include_once __DIR__ . "/../../view/inicio.php";
    }

}