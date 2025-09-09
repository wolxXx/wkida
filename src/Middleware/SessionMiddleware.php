<?php

namespace App\Middleware;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;

class SessionMiddleware implements MiddlewareInterface
{
    /**
     * {@inheritdoc}
     */
    public function process(Request $request, RequestHandler $handler): Response
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        // Create a simple session wrapper with get and set methods
        $session = new class() {
            public function get(string $key, $default = null)
            {
                return $_SESSION[$key] ?? $default;
            }

            public function set(string $key, $value): void
            {
                $_SESSION[$key] = $value;
            }

            public function delete(string $key): void
            {
                if (isset($_SESSION[$key])) {
                    unset($_SESSION[$key]);
                }
            }

            public function clear(): void
            {
                $_SESSION = [];
            }

            public function has(string $key): bool
            {
                return isset($_SESSION[$key]);
            }
        };

        // Add session to the request attributes
        $request = $request->withAttribute('session', $session);

        return $handler->handle($request);
    }
}