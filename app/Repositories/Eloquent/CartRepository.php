<?php

namespace App\Repositories\Eloquent;

use App\Models\CartItem;
use App\Repositories\Contracts\CartRepositoryInterface;
use Illuminate\Support\Facades\DB;

class CartRepository implements CartRepositoryInterface
{
    public function getByUser(int $userId)
    {
        return CartItem::with(['product.primaryImage', 'variant.inventory'])
            ->where('user_id', $userId)
            ->get();
    }

    public function addItem(int $userId, int $productId, ?int $variantId, int $quantity)
    {
        $existingItem = CartItem::where('user_id', $userId)
            ->where('product_id', $productId)
            ->where('product_variant_id', $variantId)
            ->first();

        if ($existingItem) {
            $existingItem->quantity += $quantity;
            $existingItem->save();
            return $existingItem;
        }

        return CartItem::create([
            'user_id' => $userId,
            'product_id' => $productId,
            'product_variant_id' => $variantId,
            'quantity' => $quantity,
        ]);
    }

    public function updateQuantity(int $userId, int $itemId, int $quantity)
    {
        $item = CartItem::where('user_id', $userId)->findOrFail($itemId);

        if ($quantity <= 0) {
            $item->delete();
            return null;
        }

        $item->quantity = $quantity;
        $item->save();
        return $item;
    }

    public function removeItem(int $userId, int $itemId)
    {
        return CartItem::where('user_id', $userId)->findOrFail($itemId)->delete();
    }

    public function clear(int $userId)
    {
        return CartItem::where('user_id', $userId)->delete();
    }

    public function getTotal(int $userId)
    {
        $items = $this->getByUser($userId);

        return $items->sum(function ($item) {
            $price = $item->variant?->price ?? $item->product->price;
            return $price * $item->quantity;
        });
    }
}
