@extends('frontend.layouts.main')

@section('content')
<section class="py-10 px-6">
    <div class="max-w-7xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <h1 class="font-display text-3xl text-gray-900 dark:text-white">Collections</h1>
            @can('create', App\Models\Collection::class)
                <a href="{{ route('admin.collections.create') }}"
                   class="bg-luxury-gold text-luxury-black px-4 py-2 text-sm tracking-wide">
                    + New Collection
                </a>
            @endcan
        </div>

        <div class="overflow-x-auto bg-white dark:bg-luxury-charcoal border border-gray-200 dark:border-luxury-gray">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 dark:bg-black">
                    <tr class="text-left text-gray-600 dark:text-luxury-silver">
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Slug</th>
                        <th class="px-4 py-3">Release Date</th>
                        <th class="px-4 py-3">Featured</th>
                        <th class="px-4 py-3">Active</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-luxury-gray">
                    @forelse($collections as $collection)
                        <tr class="text-gray-900 dark:text-white">
                            <td class="px-4 py-3">{{ $collection->id }}</td>
                            <td class="px-4 py-3">{{ $collection->name }}</td>
                            <td class="px-4 py-3">{{ $collection->slug }}</td>
                            <td class="px-4 py-3">{{ optional($collection->release_date)->format('Y-m-d') }}</td>
                            <td class="px-4 py-3">
                                @if($collection->is_featured)
                                    <span class="text-luxury-gold">Yes</span>
                                @else
                                    <span class="text-gray-500">No</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if($collection->is_active)
                                    <span class="text-green-600">Active</span>
                                @else
                                    <span class="text-gray-500">Hidden</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right space-x-2">
                                @can('update', $collection)
                                    <a href="{{ route('admin.collections.edit', $collection->id) }}"
                                       class="text-xs underline">Edit</a>
                                @endcan
                                @can('delete', $collection)
                                    <form action="{{ route('admin.collections.destroy', $collection->id) }}"
                                          method="POST"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="text-xs text-red-500 underline"
                                                onclick="return confirm('Delete this collection?')">
                                            Delete
                                        </button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500 dark:text-luxury-silver">
                                No collections found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $collections->links() }}
        </div>
    </div>
</section>
@endsection

