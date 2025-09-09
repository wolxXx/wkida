<?php

namespace App\Controller;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Entity\Product;
use App\Entity\Category;

class ProductController extends BaseController
{
    /**
     * List all products
     *
     * @param Request $request
     * @param Response $response
     * @param array $args
     * @return Response
     */
    public function listAll(Request $request, Response $response, array $args = []): Response
    {
        $page = $request->getQueryParams()['page'] ?? 1;
        $limit = 12;
        $offset = ($page - 1) * $limit;

        $productRepository = $this->entityManager->getRepository(Product::class);
        $products = $productRepository->findBy([], ['name' => 'ASC'], $limit, $offset);

        $totalProducts = count($productRepository->findAll());
        $totalPages = ceil($totalProducts / $limit);

        $this->logger->info('All products listed', [
            'page' => $page,
            'limit' => $limit,
            'totalProducts' => $totalProducts,
            'totalPages' => $totalPages
        ]);

        return $this->render($response, 'products/list.twig', [
            'products' => $products,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'pageTitle' => 'All Products'
        ]);
    }

    /**
     * Show a single product
     *
     * @param Request $request
     * @param Response $response
     * @param array $args
     * @return Response
     */
    public function show(Request $request, Response $response, array $args = []): Response
    {
        // Debug: Log the args array to see what's being passed
        $this->logger->debug('ProductController::show args', ['args' => $args]);

        $productId = $args['id'] ?? null;
        if ($productId === null) {
            return $this->render($response->withStatus(404), 'error/404.twig', [
                'message' => 'Product ID is missing'
            ]);
        }
        $productRepository = $this->entityManager->getRepository(Product::class);
        $product = $productRepository->find($productId);

        if (!$product) {
            // Product not found
            $this->logger->warning('Product not found', ['productId' => $productId]);
            return $this->render($response->withStatus(404), 'error/404.twig', [
                'message' => 'Product not found'
            ]);
        }

        $this->logger->info('Product viewed', [
            'productId' => $product->getId(),
            'productName' => $product->getName()
        ]);

        return $this->render($response, 'products/detail.twig', [
            'product' => $product,
            'pageTitle' => $product->getName()
        ]);
    }

    /**
     * List products by category
     *
     * @param Request $request
     * @param Response $response
     * @param array $args
     * @return Response
     */
    public function listByCategory(Request $request, Response $response, array $args = []): Response
    {
        // Debug: Log the args array to see what's being passed
        $this->logger->debug('ProductController::listByCategory args', ['args' => $args]);

        $categoryId = $args['id'] ?? null;
        if ($categoryId === null) {
            return $this->render($response->withStatus(404), 'error/404.twig', [
                'message' => 'Category ID is missing'
            ]);
        }
        $categoryRepository = $this->entityManager->getRepository(Category::class);
        $category = $categoryRepository->find($categoryId);

        if (!$category) {
            // Category not found
            $this->logger->warning('Category not found', ['categoryId' => $categoryId]);
            return $this->render($response->withStatus(404), 'error/404.twig', [
                'message' => 'Category not found'
            ]);
        }

        $this->logger->info('Products listed by category', [
            'categoryId' => $category->getId(),
            'categoryName' => $category->getName()
        ]);

        $page = $request->getQueryParams()['page'] ?? 1;
        $limit = 12;
        $offset = ($page - 1) * $limit;

        $productRepository = $this->entityManager->getRepository(Product::class);
        $products = $productRepository->findBy(['category' => $category], ['name' => 'ASC'], $limit, $offset);

        $totalProducts = count($productRepository->findBy(['category' => $category]));
        $totalPages = ceil($totalProducts / $limit);

        return $this->render($response, 'products/list.twig', [
            'products' => $products,
            'category' => $category,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'pageTitle' => 'Products in ' . $category->getName()
        ]);
    }
}
