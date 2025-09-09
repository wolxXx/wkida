<?php

use Slim\App;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Controller\HomeController;
use App\Controller\ProductController;
use App\Controller\CartController;
use App\Controller\CheckoutController;
use Doctrine\DBAL\DriverManager;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\ORMSetup;
use Slim\Views\Twig;
use App\Logger\FileLogger;
use Psr\Log\LoggerInterface;

return function (App $app) {
    // Create dependencies that will be used by all controllers

    // Create Twig view
    $view = Twig::create(__DIR__ . '/../templates', [
        'cache' => false,
        'debug' => true,
        'auto_reload' => true,
    ]);

    // Create EntityManager
    $connectionParams = [
        'dbname' => 'wkida_shop',
        'user' => 'root',
        'password' => 'root',
        'host' => 'mysql',
        'driver' => 'pdo_mysql',
    ];
    $connection = DriverManager::getConnection($connectionParams);
    $paths = [__DIR__ . '/../src/Entity'];
    $isDevMode = true;
    $config = ORMSetup::createAttributeMetadataConfiguration(
        $paths,
        $isDevMode,
        null,
        null
    );
    $entityManager = new EntityManager($connection, $config);

    // Create Logger
    $logFile = __DIR__ . '/../app.log';
    $logger = new FileLogger($logFile);

    // Home page
    $app->get('/', function (Request $request, Response $response, array $args) use ($view, $entityManager, $logger) {
        $controller = new HomeController($view, $entityManager, $logger);
        return $controller->index($request, $response, $args);
    })->setName('home');

    // Product routes
    $app->get('/products', function (Request $request, Response $response, array $args) use ($view, $entityManager, $logger) {
        $controller = new ProductController($view, $entityManager, $logger);
        return $controller->listAll($request, $response, $args);
    })->setName('products');

    $app->get('/products/{id:[0-9]+}', function (Request $request, Response $response, array $args) use ($view, $entityManager, $logger) {
        $controller = new ProductController($view, $entityManager, $logger);
        return $controller->show($request, $response, $args);
    })->setName('product.show');

    $app->get('/categories/{id:[0-9]+}/products', function (Request $request, Response $response, array $args) use ($view, $entityManager, $logger) {
        $controller = new ProductController($view, $entityManager, $logger);
        return $controller->listByCategory($request, $response, $args);
    })->setName('category.products');

    // Cart routes
    $app->get('/cart', function (Request $request, Response $response, array $args) use ($view, $entityManager, $logger) {
        $controller = new CartController($view, $entityManager, $logger);
        return $controller->show($request, $response, $args);
    })->setName('cart');

    $app->post('/cart/add', function (Request $request, Response $response, array $args) use ($view, $entityManager, $logger) {
        $controller = new CartController($view, $entityManager, $logger);
        return $controller->add($request, $response, $args);
    })->setName('cart.add');

    $app->post('/cart/update', function (Request $request, Response $response, array $args) use ($view, $entityManager, $logger) {
        $controller = new CartController($view, $entityManager, $logger);
        return $controller->update($request, $response, $args);
    })->setName('cart.update');

    $app->post('/cart/remove', function (Request $request, Response $response, array $args) use ($view, $entityManager, $logger) {
        $controller = new CartController($view, $entityManager, $logger);
        return $controller->remove($request, $response, $args);
    })->setName('cart.remove');

    // Checkout routes
    $app->get('/checkout', function (Request $request, Response $response, array $args) use ($view, $entityManager, $logger) {
        $controller = new CheckoutController($view, $entityManager, $logger);
        return $controller->index($request, $response, $args);
    })->setName('checkout');

    $app->post('/checkout/process', function (Request $request, Response $response, array $args) use ($view, $entityManager, $logger) {
        $controller = new CheckoutController($view, $entityManager, $logger);
        return $controller->process($request, $response, $args);
    })->setName('checkout.process');

    $app->get('/checkout/success', function (Request $request, Response $response, array $args) use ($view, $entityManager, $logger) {
        $controller = new CheckoutController($view, $entityManager, $logger);
        return $controller->success($request, $response, $args);
    })->setName('checkout.success');
};
