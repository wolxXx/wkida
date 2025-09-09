<?php

namespace App\Controller;

use Doctrine\ORM\EntityManager;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Log\LoggerInterface;
use Slim\Views\Twig;

abstract class BaseController
{
    protected Twig $view;
    protected EntityManager $entityManager;
    protected LoggerInterface $logger;

    public function __construct(Twig $view, EntityManager $entityManager, LoggerInterface $logger)
    {
        $this->view = $view;
        $this->entityManager = $entityManager;
        $this->logger = $logger;
    }

    /**
     * Render a template
     *
     * @param Response $response
     * @param string $template
     * @param array $data
     * @return Response
     */
    protected function render(Response $response, string $template, array $data = []): Response
    {
        return $this->view->render($response, $template, $data);
    }

    /**
     * Return JSON response
     *
     * @param Response $response
     * @param array $data
     * @param int $status
     * @return Response
     */
    protected function jsonResponse(Response $response, array $data, int $status = 200): Response
    {
        $response->getBody()->write(json_encode($data));

        return $response
            ->withHeader('Content-Type', 'application/json')
            ->withStatus($status);
    }
}
