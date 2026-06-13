<?php

namespace App\Repositories\Contracts;

interface CartRepositoryInterface
{
    public function getByUser(int $userId);
    public function addItem(int $userId, int $productId, ?int $variantId, int $quantity);
    public function updateQuantity(int $userId, int $itemId, int $quantity);
    public function removeItem(int $userId, int $itemId);
    public function clear(int $userId);
    public function getTotal(int $userId);
}
