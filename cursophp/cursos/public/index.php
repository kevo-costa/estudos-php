<?php

require __DIR__ . '/../vendor/autoload.php';
use Kevin\Cursos\Controller\ListarCursos;
use Kevin\Cursos\Controller\FormularioInsercaoCurso;
use Kevin\Cursos\Controller\Inicio;

switch (@$_SERVER['PATH_INFO']) {
  case '/listar-cursos':
    $controlador = new ListarCursos();
    $controlador->processaRequisicao();
    break;
  
  case '/novo-curso':
    $controlador = new FormularioInsercaoCurso();
    $controlador->processaRequisicao();
    break;

    case '':
    case '/':
    case '/index':
      $controlador = new Inicio();
      $controlador->processaRequisicao();
      break;

  default:
    echo "Erro 404 - Página não encontrada";
    break;
}
