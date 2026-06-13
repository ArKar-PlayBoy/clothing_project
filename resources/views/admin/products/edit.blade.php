@extends('frontend.layouts.main')

@section('content')
<section class="py-10 px-6">
    <div class="max-w-3xl mx-auto">
        <h1 class="font-display text-3xl mb-6 text-gray-900 dark:text-white">Edit Product</h1>

        <form method="POST" action="{{ route('admin.products.update', $product->id) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm mb-1 text-gray-700 dark:text-luxury-silver">Name</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}"
                       class="w-full bg-white dark:bg-luxury-charcoal border border-gray-300 dark:border-luxury-gray px-3 py-2 text-gray-900 dark:text-white">
                @error('name')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm mb-1 text-gray-700 dark:text-luxury-silver">Slug (optional)</label>
                <input type="text" name="slug" value="{{ old('slug', $product->slug) }}"
                       class="w-full bg-white dark:bg-luxury-charcoal border border-gray-300 dark:border-luxury-gray px-3 py-2 text-gray-900 dark:text-white">
                @error('slug')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm mb-1 text-gray-700 dark:text-luxury-silver">Description</label>
                <textarea name="description" rows="3"
                          class="w-full bg-white dark:bg-luxury-charcoal border border-gray-300 dark:border-luxury-gray px-3 py-2 text-gray-900 dark:text-white">{{ old('description', $product->description) }}</textarea>
                @error('description')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm mb-1 text-gray-700 dark:text-luxury-silver">Story (optional)</label>
                <textarea name="story" rows="3"
                          class="w-full bg-white dark:bg-luxury-charcoal border border-gray-300 dark:border-luxury-gray px-3 py-2 text-gray-900 dark:text-white">{{ old('story', $product->story) }}</textarea>
                @error('story')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm mb-1 text-gray-700 dark:text-luxury-silver">Price</label>
                    <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}"
                           class="w-full bg-white dark:bg-luxury-charcoal border border-gray-300 dark:border-luxury-gray px-3 py-2 text-gray-900 dark:text-white">
                    @error('price')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm mb-1 text-gray-700 dark:text-luxury-silver">Compare at Price</label>
                    <input type="number" step="0.01" name="compare_price" value="{{ old('compare_price', $product->compare_price) }}"
                           class="w-full bg-white dark:bg-luxury-charcoal border border-gray-300 dark:border-luxury-gray px-3 py-2 text-gray-900 dark:text-white">
                    @error('compare_price')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm mb-1 text-gray-700 dark:text-luxury-silver">SKU</label>
                    <input type="text" name="sku" value="{{ old('sku', $product->sku) }}"
                           class="w-full bg-white dark:bg-luxury-charcoal border border-gray-300 dark:border-luxury-gray px-3 py-2 text-gray-900 dark:text-white">
                    @error('sku')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm mb-1 text-gray-700 dark:text-luxury-silver">Brand</label>
                    <select name="brand_id"
                            class="w-full bg-white dark:bg-luxury-charcoal border border-gray-300 dark:border-luxury-gray px-3 py-2 text-gray-900 dark:text-white">
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" @selected(old('brand_id', $product->brand_id) == $brand->id)>{{ $brand->name }}</option>
                        @endforeach
                    </select>
                    @error('brand_id')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="block text-sm mb-1 text-gray-700 dark:text-luxury-silver">Collection (optional)</label>
                <select name="collection_id"
                        class="w-full bg-white dark:bg-luxury-charcoal border border-gray-300 dark:border-luxury-gray px-3 py-2 text-gray-900 dark:text-white">
                    <option value="">None</option>
                    @foreach($collections as $collection)
                        <option value="{{ $collection->id }}" @selected(old('collection_id', $product->collection_id) == $collection->id)>{{ $collection->name }}</option>
                    @endforeach
                </select>
                @error('collection_id')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-center gap-6">
                <label class="inline-flex items-center gap-2 text-sm text-gray-700 dark:text-luxury-silver">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))>
                    <span>Featured</span>
                </label>
                <label class="inline-flex items-center gap-2 text-sm text-gray-700 dark:text-luxury-silver">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active))>
                    <span>Active</span>
                </label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4">
                <a href="{{ route('admin.products.index') }}" class="text-sm text-gray-600 dark:text-luxury-silver underline">
                    Cancel
                </a>
                <button type="submit"
                        class="bg-luxury-gold text-luxury-black px-6 py-2 text-sm tracking-wide">
                    Update Product
                </button>
            </div>
        </form>
    </div>
</section>
@endsection

