<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Brand;
use App\Models\Collection;
use App\Services\ProductService;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ProductController extends Controller
{
    public function __construct(
        protected ProductService $productService
    ) {}

    // FRONTEND METHODS

    public function index(Request $request)
    {
        $query = Product::with(['brand', 'primaryImage', 'variants.inventory'])
            ->where('is_active', true);

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->has('brand')) {
            $query->where('brand_id', $request->brand);
        }

        if ($request->has('collection')) {
            $query->where('collection_id', $request->collection);
        }

        $products = $query->orderBy('created_at', 'desc')->paginate(12);
        $brands = Brand::where('is_active', true)->get();
        $collections = Collection::where('is_active', true)->get();

        return view('frontend.products.index', compact('products', 'brands', 'collections'));
    }

    public function show(string $slug)
    {
        $product = $this->productService->getProductBySlug($slug);

        $relatedProducts = Product::with(['brand', 'primaryImage'])
            ->where('id', '!=', $product->id)
            ->where(function($q) use ($product) {
                $q->where('brand_id', $product->brand_id)
                    ->orWhere('collection_id', $product->collection_id);
            })
            ->where('is_active', true)
            ->limit(4)
            ->get();

        return view('frontend.products.show', compact('product', 'relatedProducts'));
    }

    // ADMIN METHODS

    public function adminIndex()
    {
        Gate::authorize('viewAny', Product::class);

        $products = Product::with(['brand', 'primaryImage'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.products.index', compact('products'));
    }

    public function adminCreate()
    {
        Gate::authorize('create', Product::class);

        $brands = Brand::where('is_active', true)->get();
        $collections = Collection::where('is_active', true)->get();

        return view('admin.products.create', compact('brands', 'collections'));
    }

    public function adminStore(StoreProductRequest $request)
    {
        Gate::authorize('create', Product::class);

        $product = $this->productService->createProduct($request->validated());

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully');
    }

    public function adminEdit(int $id)
    {
        $product = Product::with(['variants', 'images'])->findOrFail($id);
        Gate::authorize('update', $product);
        $brands = Brand::where('is_active', true)->get();
        $collections = Collection::where('is_active', true)->get();

        return view('admin.products.edit', compact('product', 'brands', 'collections'));
    }

    public function adminUpdate(UpdateProductRequest $request, int $id)
    {
        $product = Product::findOrFail($id);
        Gate::authorize('update', $product);

        $this->productService->updateProduct($id, $request->validated());

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully');
    }

    public function adminDestroy(int $id)
    {
        $product = Product::findOrFail($id);
        Gate::authorize('delete', $product);

        $this->productService->deleteProduct($id);

        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully');
    }
}
