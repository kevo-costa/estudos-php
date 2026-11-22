<?php

namespace Kevin\Cursos\Controller;

class FormularioInsercaoCurso implements InterfaceControladoraRequisicao
{

    public function processaRequisicao(): void
    {
        $titulo = "Cadastro de Curso";
        include_once __DIR__ . "/../../view/cursos/novo-curso.php";
    }

}