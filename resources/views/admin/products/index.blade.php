@extends('frontend.layouts.main')

@section('content')
<section class="py-10 px-6">
    <div class="max-w-7xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <h1 class="font-display text-3xl text-gray-900 dark:text-white">Products</h1>
            @can('create', App\Models\Product::class)
                <a href="{{ route('admin.products.create') }}"
                   class="bg-luxury-gold text-luxury-black px-4 py-2 text-sm tracking-wide">
                    + New Product
                </a>
            @endcan
        </div>

        <div class="overflow-x-auto bg-white dark:bg-luxury-charcoal border border-gray-200 dark:border-luxury-gray">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 dark:bg-black">
                    <tr class="text-left text-gray-600 dark:text-luxury-silver">
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Brand</th>
                        <th class="px-4 py-3">Price</th>
                        <th class="px-4 py-3">Active</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-luxury-gray">
                    @forelse($products as $product)
                        <tr class="text-gray-900 dark:text-white">
                            <td class="px-4 py-3">{{ $product->id }}</td>
                            <td class="px-4 py-3">{{ $product->name }}</td>
                            <td class="px-4 py-3">{{ $product->brand->name ?? '-' }}</td>
                            <td class="px-4 py-3">${{ number_format($product->price, 2) }}</td>
                            <td class="px-4 py-3">
                                @if($product->is_active)
                                    <span class="text-green-600">Active</span>
                                @else
                                    <span class="text-gray-500">Hidden</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right space-x-2">
                                @can('update', $product)
                                    <a href="{{ route('admin.products.edit', $product->id) }}"
                                       class="text-xs underline">Edit</a>
                                @endcan
                                @can('delete', $product)
                                    <form action="{{ route('admin.products.destroy', $product->id) }}"
                                          method="POST"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="text-xs text-red-500 underline"
                                                onclick="return confirm('Delete this product?')">
                                            Delete
                                        </button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-500 dark:text-luxury-silver">
                                No products found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $products->links() }}
        </div>
    </div>
</section>
@endsection

