<?php

namespace App\Services;

use App\Repositories\Contracts\CartRepositoryInterface;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Auth;

class CartService
{
    public function __construct(
        private CartRepositoryInterface $cartRepository
    ) {}

    public function getCart()
    {
        $userId = Auth::id();
        return $this->cartRepository->getByUser($userId);
    }

    public function getCartTotal()
    {
        $userId = Auth::id();
        return $this->cartRepository->getTotal($userId);
    }

    public function addToCart(int $productId, ?int $variantId = null, int $quantity = 1)
    {
        $userId = Auth::id();

        $product = Product::findOrFail($productId);

        if ($variantId) {
            $variant = ProductVariant::with('inventory')->findOrFail($variantId);

            $availableQty = $variant->inventory?->availableQuantity() ?? 0;
            if ($availableQty < $quantity) {
                throw new \Exception("Not enough stock. Available: {$availableQty}");
            }
        }

        return $this->cartRepository->addItem($userId, $productId, $variantId, $quantity);
    }

    public function updateQuantity(int $itemId, int $quantity)
    {
        $userId = Auth::id();

        // Check if item belongs to user before updating
        $item = $this->cartRepository->getByUser($userId)
            ->find($itemId);

        if (!$item) {
            throw new \Exception('Cart item not found');
        }

        if ($quantity > 0 && $item->variant) {
            $availableQty = $item->variant->inventory?->availableQuantity() ?? 0;
            if ($availableQty < $quantity) {
                throw new \Exception("Not enough stock. Available: {$availableQty}");
            }
        }

        return $this->cartRepository->updateQuantity($userId, $itemId, $quantity);
    }

    public function removeFromCart(int $itemId)
    {
        $userId = Auth::id();
        return $this->cartRepository->removeItem($userId, $itemId);
    }

    public function clearCart()
    {
        $userId = Auth::id();
        return $this->cartRepository->clear($userId);
    }

    public function getCartCount()
    {
        $userId = Auth::id();
        return $this->cartRepository->getByUser($userId)->sum('quantity');
    }
}
