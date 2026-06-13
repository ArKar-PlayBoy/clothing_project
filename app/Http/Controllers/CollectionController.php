<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\Product;
use App\Services\CollectionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CollectionController extends Controller
{
    public function __construct(
        protected CollectionService $collectionService
    ) {}

    // FRONTEND
    public function index()
    {
        $collections = $this->collectionService->getAllActive();

        return view('frontend.collections.index', compact('collections'));
    }

    public function show(string $slug)
    {
        $collection = $this->collectionService->getBySlug($slug);

        $products = Product::with(['brand', 'primaryImage', 'variants.inventory'])
            ->where('collection_id', $collection->id)
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('frontend.collections.show', compact('collection', 'products'));
    }

    // ADMIN
    public function adminIndex()
    {
        Gate::authorize('viewAny', Collection::class);

        $collections = Collection::orderBy('created_at', 'desc')->paginate(20);
        return view('admin.collections.index', compact('collections'));
    }

    public function adminCreate()
    {
        Gate::authorize('create', Collection::class);

        return view('admin.collections.create');
    }

    public function adminStore(Request $request)
    {
        Gate::authorize('create', Collection::class);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:collections,slug'],
            'description' => ['nullable', 'string'],
            'release_date' => ['nullable', 'date'],
            'is_featured' => ['boolean'],
            'is_active' => ['boolean'],
        ]);

        $this->collectionService->create($data);

        return redirect()->route('admin.collections.index')->with('success', 'Collection created');
    }

    public function adminEdit(int $id)
    {
        $collection = Collection::findOrFail($id);
        Gate::authorize('update', $collection);
        return view('admin.collections.edit', compact('collection'));
    }

    public function adminUpdate(Request $request, int $id)
    {
        $collection = Collection::findOrFail($id);
        Gate::authorize('update', $collection);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:collections,slug,' . $id],
            'description' => ['nullable', 'string'],
            'release_date' => ['nullable', 'date'],
            'is_featured' => ['boolean'],
            'is_active' => ['boolean'],
        ]);

        $this->collectionService->update($id, $data);

        return redirect()->route('admin.collections.index')->with('success', 'Collection updated');
    }

    public function adminDestroy(int $id)
    {
        $collection = Collection::findOrFail($id);
        Gate::authorize('delete', $collection);

        $this->collectionService->delete($id);

        return redirect()->route('admin.collections.index')->with('success', 'Collection deleted');
    }
}
