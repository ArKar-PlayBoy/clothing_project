<?php

namespace App\Repositories\Contracts;

interface CollectionRepositoryInterface
{
    public function getAll(bool $activeOnly = true, int $perPage = 12);
    public function getBySlug(string $slug);
    public function getFeatured(int $limit = 4);
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id);
}
