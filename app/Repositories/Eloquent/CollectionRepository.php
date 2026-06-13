<?php

namespace App\Repositories\Eloquent;

use App\Models\Collection;
use App\Repositories\Contracts\CollectionRepositoryInterface;

class CollectionRepository implements CollectionRepositoryInterface
{
    public function getAll(bool $activeOnly = true, int $perPage = 12)
    {
        $query = Collection::orderBy('release_date', 'desc');
        
        if ($activeOnly) {
            $query->where('is_active', true);
        }

        return $query->paginate($perPage);
    }

    public function getBySlug(string $slug)
    {
        return Collection::with(['media', 'products.primaryImage'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();
    }

    public function getFeatured(int $limit = 4)
    {
        return Collection::where('is_active', true)
            ->where('is_featured', true)
            ->limit($limit)
            ->get();
    }

    public function create(array $data)
    {
        return Collection::create($data);
    }

    public function update(int $id, array $data)
    {
        $collection = Collection::findOrFail($id);
        $collection->update($data);
        return $collection;
    }

    public function delete(int $id)
    {
        $collection = Collection::findOrFail($id);
        $collection->delete();
    }
}
