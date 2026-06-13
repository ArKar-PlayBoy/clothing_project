<?php

namespace App\Repositories\Contracts;

interface WishlistRepositoryInterface
{
    public function getByUser(int $userId);
    public function addItem(int $userId, int $productId, ?int $variantId);
    public function removeItem(int $userId, int $productId, ?int $variantId);
    public function hasProduct(int $userId, int $productId, ?int $variantId);
}
