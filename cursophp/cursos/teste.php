<?php

require_once __DIR__ . '/vendor/autoload.php';

use Kevin\Cursos\Helper\EntityManagerFactory;

$entityManagerFactory = new EntityManagerFactory();
$entityManager = $entityManagerFactory->getEntityManager();

echo "EntityManager criado com sucesso!";
