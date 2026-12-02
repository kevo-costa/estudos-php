<?php

require_once __DIR__ . '/vendor/autoload.php';

use Kevin\Cursos\Helper\EntityManagerFactory;
use Doctrine\ORM\Tools\SchemaTool;


$entityManager = (new EntityManagerFactory())->getEntityManager();
$metaData = $entityManager->getMetadataFactory()->getAllMetadata();
$schemaTool = new SchemaTool($entityManager);

// Cria a tabela 'cursos' com base na entidade Curso.php
$schemaTool->createSchema($metaData);