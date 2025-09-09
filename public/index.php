<?php

use DI\Bridge\Slim\Bridge;
use DI\Container;
use Slim\Views\Twig;
use Slim\Views\TwigMiddleware;

require __DIR__ . '/../vendor/autoload.php';

// Load environment variables
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

// Create Container
$container = new Container();

// Load container definitions
$containerDefinitions = require __DIR__ . '/../config/container.php';
$containerDefinitions($container);

// Create App
$app = Bridge::create($container);

// Add Twig-View Middleware
$app->add(TwigMiddleware::createFromContainer($app));

// Register routes
$routes = require __DIR__ . '/../config/routes.php';
$routes($app);

// Register middleware
$middleware = require __DIR__ . '/../config/middleware.php';
$middleware($app);

// Run app
$app->run();
