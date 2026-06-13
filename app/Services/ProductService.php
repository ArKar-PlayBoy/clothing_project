<?php

namespace App\Services;

use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Support\Str;

class ProductService
{
    public function __construct(
        private ProductRepositoryInterface $productRepository
    ) {}

    public function getAllProducts()
    {
        return $this->productRepository->getAll();
    }

    public function getProductBySlug(string $slug)
    {
        return $this->productRepository->getBySlug($slug);
    }

    public function getFeaturedProducts(int $limit = 10)
    {
        return $this->productRepository->getFeatured($limit);
    }

    public function getProductsByCollection(int $collectionId)
    {
        return $this->productRepository->getByCollection($collectionId);
    }

    public function getProductsByBrand(int $brandId)
    {
        return $this->productRepository->getByBrand($brandId);
    }

    public function searchProducts(string $query)
    {
        return $this->productRepository->search($query);
    }

    public function createProduct(array $data)
    {
        $data['slug'] = Str::slug($data['name']);
        $data['sku'] = $data['sku'] ?? strtoupper(Str::random(10));
        
        return $this->productRepository->create($data);
    }

    public function updateProduct(int $id, array $data)
    {
        if (isset($data['name'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        
        return $this->productRepository->update($id, $data);
    }

    public function deleteProduct(int $id)
    {
        return $this->productRepository->delete($id);
    }
}
