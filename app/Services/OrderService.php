<?php

namespace App\Services;

use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Repositories\Contracts\CartRepositoryInterface;
use Illuminate\Support\Str;

class OrderService
{
    private const TAX_RATE = 0.1;
    private const SHIPPING_COST = 15.00;

    public function __construct(
        private OrderRepositoryInterface $orderRepository,
        private CartRepositoryInterface $cartRepository
    ) {}

    public function getUserOrders()
    {
        $userId = \Illuminate\Support\Facades\Auth::id();
        return $this->orderRepository->getByUser($userId);
    }

    public function getOrderById(int $id)
    {
        return $this->orderRepository->getById($id);
    }

    public function getOrderByNumber(string $orderNumber)
    {
        return $this->orderRepository->getByOrderNumber($orderNumber);
    }

    public function createOrder(array $data)
    {
        $userId = \Illuminate\Support\Facades\Auth::id();
        $cartItems = $this->cartRepository->getByUser($userId);

        if ($cartItems->isEmpty()) {
            throw new \Exception('Cart is empty');
        }

        $subtotal = $cartItems->sum(function ($item) {
            $price = $item->variant?->price ?? $item->product->price;
            return $price * $item->quantity;
        });

        $tax = $subtotal * self::TAX_RATE;
        $shipping = self::SHIPPING_COST;
        $total = $subtotal + $tax + $shipping;

        $orderData = [
            'user_id' => $userId,
            'order_number' => $this->generateOrderNumber(),
            'subtotal' => $subtotal,
            'tax' => $tax,
            'shipping_cost' => $shipping,
            'total' => $total,
            'shipping_address' => $data['shipping_address'],
            'billing_address' => $data['billing_address'] ?? $data['shipping_address'],
            'notes' => $data['notes'] ?? null,
            'items' => $cartItems->map(function ($item) {
                $price = $item->variant?->price ?? $item->product->price;
                $variantName = $item->variant 
                    ? (($item->variant->color ?? '') . ' ' . ($item->variant->size ?? ''))
                    : null;

                return [
                    'product_id' => $item->product_id,
                    'product_variant_id' => $item->product_variant_id,
                    'product_name' => $item->product->name,
                    'variant_name' => trim($variantName),
                    'size' => $item->variant?->size,
                    'color' => $item->variant?->color,
                    'price' => $price,
                    'quantity' => $item->quantity,
                    'subtotal' => $price * $item->quantity,
                ];
            })->toArray(),
        ];

        $order = $this->orderRepository->create($orderData);
        
        $this->cartRepository->clear($userId);

        return $order;
    }

    public function updateOrderStatus(int $orderId, string $status)
    {
        return $this->orderRepository->updateStatus($orderId, $status);
    }

    private function generateOrderNumber(): string
    {
        return 'ORD-' . strtoupper(Str::random(8));
    }
}
