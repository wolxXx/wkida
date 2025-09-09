<?php

namespace App\Controller;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Entity\Product;

class HomeController extends BaseController
{
    /**
     * Home page
     *
     * @param Request $request
     * @param Response $response
     * @param array $args
     * @return Response
     */
    public function index(Request $request, Response $response, array $args = []): Response
    {
        // Get featured products
        $productRepository = $this->entityManager->getRepository(Product::class);
        $featuredProducts = $productRepository->findBy(['featured' => true], ['createdAt' => 'DESC'], 6);

        // Get latest products
        $latestProducts = $productRepository->findBy([], ['createdAt' => 'DESC'], 8);

        // Render the home page
        return $this->render($response, 'home.twig', [
            'featuredProducts' => $featuredProducts,
            'latestProducts' => $latestProducts,
            'pageTitle' => 'Welcome to our Online Shop'
        ]);
    }
}
