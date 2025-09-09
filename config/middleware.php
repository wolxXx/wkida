<?php

use Slim\App;
use Slim\Middleware\ErrorMiddleware;
use App\Middleware\SessionMiddleware;
use Psr\Log\LoggerInterface;

return function (App $app) {
    // Parse json, form data and xml
    $app->addBodyParsingMiddleware();

    // Add Session middleware
    $app->add(SessionMiddleware::class);

    // Add CORS middleware
    $app->add(function ($request, $handler) {
        $response = $handler->handle($request);
        return $response
            ->withHeader('Access-Control-Allow-Origin', '*')
            ->withHeader('Access-Control-Allow-Headers', 'X-Requested-With, Content-Type, Accept, Origin, Authorization')
            ->withHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, PATCH, OPTIONS');
    });

    // Add Error Middleware
    $errorMiddleware = $app->addErrorMiddleware(true, true, true);

    // Set the logger for the error middleware
    $errorMiddleware->setDefaultErrorHandler(function ($request, $exception, $displayErrorDetails, $logErrors, $logErrorDetails) use ($app) {
        $logger = $app->getContainer()->get(LoggerInterface::class);
        $logger->error('Application error', [
            'message' => $exception->getMessage(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
            'trace' => $exception->getTraceAsString()
        ]);

        // Re-throw the exception to let Slim handle it
        throw $exception;
    });

    // Return the middleware
    return $errorMiddleware;
};
