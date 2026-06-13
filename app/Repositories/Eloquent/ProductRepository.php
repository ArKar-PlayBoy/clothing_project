<?php

namespace App\Repositories\Eloquent;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;

class ProductRepository implements ProductRepositoryInterface
{
    private const CACHE_TTL = 3600;

    public function getAll()
    {
        return Cache::remember('products.all', self::CACHE_TTL, function () {
            return Product::with(['brand', 'primaryImage', 'variants.inventory'])
                ->where('is_active', true)
                ->orderBy('created_at', 'desc')
                ->get();
        });
    }

    public function getBySlug(string $slug)
    {
        return Cache::remember("products.{$slug}", self::CACHE_TTL, function () use ($slug) {
            return Product::with([
                'brand',
                'collection',
                'images',
                'variants.inventory',
                'variants.productImages'
            ])
                ->where('slug', $slug)
                ->where('is_active', true)
                ->firstOrFail();
        });
    }

    public function getFeatured(int $limit = 10)
    {
        return Cache::remember("products.featured.{$limit}", self::CACHE_TTL, function () use ($limit) {
            return Product::with(['brand', 'primaryImage', 'variants.inventory'])
                ->where('is_featured', true)
                ->where('is_active', true)
                ->orderBy('created_at', 'desc')
                ->limit($limit)
                ->get();
        });
    }

    public function getByCollection(int $collectionId)
    {
        return Product::with(['brand', 'primaryImage', 'variants.inventory'])
            ->where('collection_id', $collectionId)
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getByBrand(int $brandId)
    {
        return Product::with(['brand', 'primaryImage', 'variants.inventory'])
            ->where('brand_id', $brandId)
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function search(string $query)
    {
        return Product::with(['brand', 'primaryImage'])
            ->where(function (Builder $q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('description', 'like', "%{$query}%")
                    ->orWhere('sku', 'like', "%{$query}%");
            })
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function create(array $data)
    {
        $product = Product::create($data);
        $this->clearCache($product->slug);
        return $product;
    }

    public function update(int $id, array $data)
    {
        $product = Product::findOrFail($id);
        $oldSlug = $product->slug;
        $product->update($data);
        $this->clearCache($oldSlug);
        if ($product->slug !== $oldSlug) {
            $this->clearCache($product->slug);
        }
        return $product;
    }

    public function delete(int $id)
    {
        $product = Product::findOrFail($id);
        $slug = $product->slug;
        $product->delete();
        $this->clearCache($slug);
    }

    private function clearCache(?string $slug = null): void
    {
        Cache::forget('products.all');
        // Clear common featured limits
        Cache::forget('products.featured.8');
        Cache::forget('products.featured.10');

        if ($slug) {
            Cache::forget("products.{$slug}");
        }
    }
}
