<?php

namespace App\Controller;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Entity\Product;

class CartController extends BaseController
{
    /**
     * Show the shopping cart
     *
     * @param Request $request
     * @param Response $response
     * @param array $args
     * @return Response
     */
    public function show(Request $request, Response $response, array $args = []): Response
    {
        $session = $request->getAttribute('session');
        $cart = $session->get('cart', []);
        $cartItems = [];
        $totalPrice = 0;

        if (!empty($cart)) {
            $productRepository = $this->entityManager->getRepository(Product::class);

            foreach ($cart as $productId => $quantity) {
                $product = $productRepository->find($productId);
                if ($product) {
                    $cartItems[] = [
                        'product' => $product,
                        'quantity' => $quantity,
                        'subtotal' => $product->getPrice() * $quantity
                    ];
                    $totalPrice += $product->getPrice() * $quantity;
                }
            }
        }

        return $this->render($response, 'cart/show.twig', [
            'cartItems' => $cartItems,
            'totalPrice' => $totalPrice,
            'pageTitle' => 'Your Shopping Cart'
        ]);
    }

    /**
     * Add a product to the cart
     *
     * @param Request $request
     * @param Response $response
     * @param array $args
     * @return Response
     */
    public function add(Request $request, Response $response, array $args = []): Response
    {
        $data = $request->getParsedBody();
        $productId = $data['product_id'] ?? null;
        $quantity = (int)($data['quantity'] ?? 1);

        if (!$productId || $quantity <= 0) {
            return $this->jsonResponse($response, [
                'success' => false,
                'message' => 'Invalid product or quantity'
            ], 400);
        }

        // Check if product exists
        $productRepository = $this->entityManager->getRepository(Product::class);
        $product = $productRepository->find($productId);

        if (!$product) {
            return $this->jsonResponse($response, [
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }

        // Add to cart in session
        $session = $request->getAttribute('session');
        $cart = $session->get('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId] += $quantity;
        } else {
            $cart[$productId] = $quantity;
        }

        $session->set('cart', $cart);

        return $this->jsonResponse($response, [
            'success' => true,
            'message' => 'Product added to cart',
            'cartCount' => array_sum($cart)
        ]);
    }

    /**
     * Update cart item quantity
     *
     * @param Request $request
     * @param Response $response
     * @param array $args
     * @return Response
     */
    public function update(Request $request, Response $response, array $args = []): Response
    {
        $data = $request->getParsedBody();
        $productId = $data['product_id'] ?? null;
        $quantity = (int)($data['quantity'] ?? 0);

        if (!$productId) {
            return $this->jsonResponse($response, [
                'success' => false,
                'message' => 'Product ID is required'
            ], 400);
        }

        $session = $request->getAttribute('session');
        $cart = $session->get('cart', []);

        if (!isset($cart[$productId])) {
            return $this->jsonResponse($response, [
                'success' => false,
                'message' => 'Product not in cart'
            ], 404);
        }

        if ($quantity <= 0) {
            // Remove from cart
            unset($cart[$productId]);
        } else {
            // Update quantity
            $cart[$productId] = $quantity;
        }

        $session->set('cart', $cart);

        return $this->jsonResponse($response, [
            'success' => true,
            'message' => 'Cart updated',
            'cartCount' => array_sum($cart)
        ]);
    }

    /**
     * Remove an item from the cart
     *
     * @param Request $request
     * @param Response $response
     * @param array $args
     * @return Response
     */
    public function remove(Request $request, Response $response, array $args = []): Response
    {
        $data = $request->getParsedBody();
        $productId = $data['product_id'] ?? null;

        if (!$productId) {
            return $this->jsonResponse($response, [
                'success' => false,
                'message' => 'Product ID is required'
            ], 400);
        }

        $session = $request->getAttribute('session');
        $cart = $session->get('cart', []);

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            $session->set('cart', $cart);
        }

        return $this->jsonResponse($response, [
            'success' => true,
            'message' => 'Product removed from cart',
            'cartCount' => array_sum($cart)
        ]);
    }
}
