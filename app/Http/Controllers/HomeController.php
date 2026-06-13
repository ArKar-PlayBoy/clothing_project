<?php

namespace App\Http\Controllers;

use App\Services\ProductService;
use App\Services\CollectionService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __construct(
        protected ProductService $productService,
        protected CollectionService $collectionService
    ) {}

    public function index()
    {
        $featuredProducts = $this->productService->getFeaturedProducts(8);
        
        $latestProducts = \App\Models\Product::with(['brand', 'primaryImage'])
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();

        $collections = $this->collectionService->getFeatured(4);

        return view('welcome', compact('featuredProducts', 'latestProducts', 'collections'));
    }
}
