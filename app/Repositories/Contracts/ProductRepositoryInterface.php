<?php

namespace App\Repositories\Contracts;

interface ProductRepositoryInterface
{
    public function getAll();
    public function getBySlug(string $slug);
    public function getFeatured(int $limit = 10);
    public function getByCollection(int $collectionId);
    public function getByBrand(int $brandId);
    public function search(string $query);
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id);
}
