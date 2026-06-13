<?php

namespace App\Services;

use App\Repositories\Contracts\WishlistRepositoryInterface;
use Illuminate\Support\Facades\Auth;

class WishlistService
{
    public function __construct(
        private WishlistRepositoryInterface $wishlistRepository
    ) {}

    public function getWishlist()
    {
        $userId = Auth::id();
        return $this->wishlistRepository->getByUser($userId);
    }

    public function addToWishlist(int $productId, ?int $variantId = null)
    {
        $userId = Auth::id();
        return $this->wishlistRepository->addItem($userId, $productId, $variantId);
    }

    public function removeFromWishlist(int $productId, ?int $variantId = null)
    {
        $userId = Auth::id();
        return $this->wishlistRepository->removeItem($userId, $productId, $variantId);
    }

    public function isInWishlist(int $productId, ?int $variantId = null)
    {
        $userId = Auth::id();
        return $this->wishlistRepository->hasProduct($userId, $productId, $variantId);
    }

    public function toggleWishlist(int $productId, ?int $variantId = null)
    {
        if ($this->isInWishlist($productId, $variantId)) {
            $this->removeFromWishlist($productId, $variantId);
            return false;
        }
        
        $this->addToWishlist($productId, $variantId);
        return true;
    }
}
