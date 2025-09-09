<?php

use DI\Container;
use Doctrine\DBAL\DriverManager;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\ORMSetup;
use Psr\Container\ContainerInterface;
use Psr\Log\LoggerInterface;
use Slim\Views\Twig;
use Twig\Loader\FilesystemLoader;
use App\Logger\FileLogger;

return function (Container $container) {
    // Database connection
    $container->set('db', function (ContainerInterface $c) {
        $connectionParams = [
            'dbname' => 'wkida_shop',
            'user' => 'root',
            'password' => 'root',
            'host' => 'mysql',
            'driver' => 'pdo_mysql',
        ];

        return DriverManager::getConnection($connectionParams);
    });

    // Entity Manager
    $container->set(EntityManager::class, function (ContainerInterface $c) {
        $paths = [__DIR__ . '/../src/Entity'];
        $isDevMode = true;

        // Create a simple "default" Doctrine ORM configuration for Attributes
        $config = ORMSetup::createAttributeMetadataConfiguration(
            $paths,
            $isDevMode,
            null,
            null
        );

        // Get the database connection
        $connection = $c->get('db');

        // Create the EntityManager
        return new EntityManager($connection, $config);
    });

    // Twig Loader - explicitly define the loader
    $container->set(\Twig\Loader\LoaderInterface::class, function (ContainerInterface $c) {
        return new \Twig\Loader\FilesystemLoader(__DIR__ . '/../templates');
    });

    // Twig view
    $container->set('view', function (ContainerInterface $c) {
        return Twig::create(__DIR__ . '/../templates', [
            'cache' => false,
            'debug' => true,
            'auto_reload' => true,
        ]);
    });

    // Register Twig by its class name as well
    $container->set(Twig::class, function (ContainerInterface $c) {
        return $c->get('view');
    });



    // Register SessionMiddleware
    $container->set(\App\Middleware\SessionMiddleware::class, function (ContainerInterface $c) {
        return new \App\Middleware\SessionMiddleware();
    });

    // Register Logger
    $container->set(LoggerInterface::class, function (ContainerInterface $c) {
        $logFile = __DIR__ . '/../app.log';
        return new FileLogger($logFile);
    });
};
