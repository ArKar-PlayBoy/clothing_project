<?php

namespace App\Services;

use App\Repositories\Contracts\CollectionRepositoryInterface;
use Illuminate\Support\Str;

class CollectionService
{
    public function __construct(
        private CollectionRepositoryInterface $collectionRepository
    ) {}

    public function getAllActive()
    {
        return $this->collectionRepository->getAll(true);
    }

    public function getFeatured(int $limit = 4)
    {
        return $this->collectionRepository->getFeatured($limit);
    }

    public function getBySlug(string $slug)
    {
        return $this->collectionRepository->getBySlug($slug);
    }

    public function create(array $data)
    {
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        return $this->collectionRepository->create($data);
    }

    public function update(int $id, array $data)
    {
        if (!empty($data['name']) && empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        return $this->collectionRepository->update($id, $data);
    }

    public function delete(int $id)
    {
        return $this->collectionRepository->delete($id);
    }
}
