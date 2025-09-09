<?php

namespace App\Controller;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Entity\Order;
use App\Entity\OrderItem;
use App\Entity\Product;

class CheckoutController extends BaseController
{
    /**
     * Show checkout form
     *
     * @param Request $request
     * @param Response $response
     * @param array $args
     * @return Response
     */
    public function index(Request $request, Response $response, array $args = []): Response
    {
        $session = $request->getAttribute('session');
        $cart = $session->get('cart', []);

        if (empty($cart)) {
            // Redirect to cart if empty
            return $response
                ->withHeader('Location', '/cart')
                ->withStatus(302);
        }

        $cartItems = [];
        $totalPrice = 0;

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

        return $this->render($response, 'checkout/index.twig', [
            'cartItems' => $cartItems,
            'totalPrice' => $totalPrice,
            'pageTitle' => 'Checkout'
        ]);
    }

    /**
     * Process checkout
     *
     * @param Request $request
     * @param Response $response
     * @param array $args
     * @return Response
     */
    public function process(Request $request, Response $response, array $args = []): Response
    {
        $session = $request->getAttribute('session');
        $cart = $session->get('cart', []);

        if (empty($cart)) {
            return $this->jsonResponse($response, [
                'success' => false,
                'message' => 'Your cart is empty'
            ], 400);
        }

        $data = $request->getParsedBody();

        // Validate form data
        $requiredFields = ['name', 'email', 'address', 'city', 'postal_code', 'country', 'payment_method'];
        foreach ($requiredFields as $field) {
            if (empty($data[$field])) {
                return $this->jsonResponse($response, [
                    'success' => false,
                    'message' => 'Please fill in all required fields',
                    'field' => $field
                ], 400);
            }
        }

        // Create order
        $order = new Order();
        $order->setCustomerName($data['name']);
        $order->setCustomerEmail($data['email']);
        $order->setCustomerAddress($data['address']);
        $order->setCustomerCity($data['city']);
        $order->setCustomerPostalCode($data['postal_code']);
        $order->setCustomerCountry($data['country']);
        $order->setPaymentMethod($data['payment_method']);
        $order->setStatus('pending');
        $order->setCreatedAt(new \DateTime());

        $totalAmount = 0;
        $productRepository = $this->entityManager->getRepository(Product::class);

        // Add order items
        foreach ($cart as $productId => $quantity) {
            $product = $productRepository->find($productId);
            if ($product) {
                $orderItem = new OrderItem();
                $orderItem->setOrder($order);
                $orderItem->setProduct($product);
                $orderItem->setQuantity($quantity);
                $orderItem->setPrice($product->getPrice());
                $orderItem->setTotal($product->getPrice() * $quantity);

                $order->addOrderItem($orderItem);
                $totalAmount += $product->getPrice() * $quantity;
            }
        }

        $order->setTotalAmount($totalAmount);

        // Save to database
        $this->entityManager->persist($order);
        $this->entityManager->flush();

        // Clear cart
        $session->set('cart', []);
        $session->set('order_id', $order->getId());

        return $this->jsonResponse($response, [
            'success' => true,
            'message' => 'Order placed successfully',
            'orderId' => $order->getId()
        ]);
    }

    /**
     * Show order success page
     *
     * @param Request $request
     * @param Response $response
     * @param array $args
     * @return Response
     */
    public function success(Request $request, Response $response, array $args = []): Response
    {
        $session = $request->getAttribute('session');
        $orderId = $session->get('order_id');

        if (!$orderId) {
            return $response
                ->withHeader('Location', '/')
                ->withStatus(302);
        }

        $orderRepository = $this->entityManager->getRepository(Order::class);
        $order = $orderRepository->find($orderId);

        if (!$order) {
            return $response
                ->withHeader('Location', '/')
                ->withStatus(302);
        }

        return $this->render($response, 'checkout/success.twig', [
            'order' => $order,
            'pageTitle' => 'Order Confirmation'
        ]);
    }
}
