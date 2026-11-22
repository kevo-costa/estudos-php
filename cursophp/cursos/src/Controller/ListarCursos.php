<?php

namespace Kevin\Cursos\Controller;

class ListarCursos implements InterfaceControladoraRequisicao
{

    public function processaRequisicao(): void
    {
        $titulo = "Lista de Cursos";
        include_once __DIR__ . "/../../view/cursos/listar-cursos.php";
    }

}