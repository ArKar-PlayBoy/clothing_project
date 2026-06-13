<?php

namespace App\Repositories\Eloquent;

use App\Models\Wishlist;
use App\Models\WishlistItem;
use App\Repositories\Contracts\WishlistRepositoryInterface;

class WishlistRepository implements WishlistRepositoryInterface
{
    public function getByUser(int $userId)
    {
        $wishlist = Wishlist::firstOrCreate(['user_id' => $userId]);
        
        return WishlistItem::with(['product.primaryImage', 'product.brand', 'variant'])
            ->where('wishlist_id', $wishlist->id)
            ->get();
    }

    public function addItem(int $userId, int $productId, ?int $variantId)
    {
        $wishlist = Wishlist::firstOrCreate(['user_id' => $userId]);

        $existingItem = WishlistItem::where('wishlist_id', $wishlist->id)
            ->where('product_id', $productId)
            ->where('product_variant_id', $variantId)
            ->first();

        if ($existingItem) {
            return $existingItem;
        }

        return WishlistItem::create([
            'wishlist_id' => $wishlist->id,
            'product_id' => $productId,
            'product_variant_id' => $variantId,
        ]);
    }

    public function removeItem(int $userId, int $productId, ?int $variantId)
    {
        $wishlist = Wishlist::where('user_id', $userId)->first();
        
        if (!$wishlist) {
            return false;
        }

        return WishlistItem::where('wishlist_id', $wishlist->id)
            ->where('product_id', $productId)
            ->where('product_variant_id', $variantId)
            ->delete();
    }

    public function hasProduct(int $userId, int $productId, ?int $variantId)
    {
        $wishlist = Wishlist::where('user_id', $userId)->first();
        
        if (!$wishlist) {
            return false;
        }

        return WishlistItem::where('wishlist_id', $wishlist->id)
            ->where('product_id', $productId)
            ->where('product_variant_id', $variantId)
            ->exists();
    }
}
