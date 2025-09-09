<?php

use Doctrine\DBAL\DriverManager;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\ORMSetup;

return function (): EntityManager {
    // Define paths to entity classes
    $paths = [__DIR__ . '/../src/Entity'];
    $isDevMode = true;

    // Database connection parameters
    $connectionParams = [
        'dbname' => 'wkida_shop',
        'user' => 'root',
        'password' => 'root',
        'host' => 'mysql',
        'driver' => 'pdo_mysql',
    ];

    // Create a configuration for Doctrine using Attributes
    $config = ORMSetup::createAttributeMetadataConfiguration(
        $paths,
        $isDevMode,
        null,
        null
    );

    // Enable second level cache in production
    if (!$isDevMode) {
        $cache = new \Symfony\Component\Cache\Adapter\PhpFilesAdapter(
            'doctrine_queries',
            0,
            __DIR__ . '/../var/cache/doctrine'
        );
        $config->setMetadataCache($cache);
        $config->setQueryCache($cache);
    }

    // Get the database connection
    $connection = DriverManager::getConnection($connectionParams, $config);

    // Create and return the EntityManager
    return new EntityManager($connection, $config);
};