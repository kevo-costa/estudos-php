<?php

namespace Kevin\Cursos\Helper;

use Doctrine\DBAL\DriverManager;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\ORMSetup;

class EntityManagerFactory
{
    /**
     * @return EntityManagerInterface
     * @throws \Doctrine\ORM\ORMException
     */
    public function getEntityManager(): EntityManagerInterface
    {
        $rootDir = __DIR__ . '/../..';
        
        // 1. Configuração dos metadados por atributos
        $config = ORMSetup::createAttributeMetadataConfiguration(
            [__DIR__ . '/..'], 
            true // Modo de desenvolvimento (true para ativar o modo dev)
        );
        
        // 2. Parâmetros de conexão do SQLite
        $connectionParams = [
            'driver' => 'pdo_sqlite',
            'path' => 'C:\xampp\htdocs\cursophp\cursos\var\data\banco.sqlite'
        ];

        // 3. Criação da conexão usando o DriverManager
        $connection = DriverManager::getConnection($connectionParams, $config);

        // 4. Instanciação direta do EntityManager
        return new EntityManager($connection, $config);
    }
}