@extends('frontend.layouts.main')

@section('content')
<section class="py-10 px-6">
    <div class="max-w-3xl mx-auto">
        <h1 class="font-display text-3xl mb-6 text-gray-900 dark:text-white">Edit Collection</h1>

        <form method="POST" action="{{ route('admin.collections.update', $collection->id) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm mb-1 text-gray-700 dark:text-luxury-silver">Name</label>
                <input type="text" name="name" value="{{ old('name', $collection->name) }}"
                       class="w-full bg-white dark:bg-luxury-charcoal border border-gray-300 dark:border-luxury-gray px-3 py-2 text-gray-900 dark:text-white">
                @error('name')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm mb-1 text-gray-700 dark:text-luxury-silver">Slug</label>
                <input type="text" name="slug" value="{{ old('slug', $collection->slug) }}"
                       class="w-full bg-white dark:bg-luxury-charcoal border border-gray-300 dark:border-luxury-gray px-3 py-2 text-gray-900 dark:text-white">
                @error('slug')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm mb-1 text-gray-700 dark:text-luxury-silver">Description</label>
                <textarea name="description" rows="3"
                          class="w-full bg-white dark:bg-luxury-charcoal border border-gray-300 dark:border-luxury-gray px-3 py-2 text-gray-900 dark:text-white">{{ old('description', $collection->description) }}</textarea>
                @error('description')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm mb-1 text-gray-700 dark:text-luxury-silver">Release Date</label>
                <input type="date" name="release_date" value="{{ old('release_date', optional($collection->release_date)->format('Y-m-d')) }}"
                       class="w-full bg-white dark:bg-luxury-charcoal border border-gray-300 dark:border-luxury-gray px-3 py-2 text-gray-900 dark:text-white">
                @error('release_date')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-center gap-6">
                <label class="inline-flex items-center gap-2 text-sm text-gray-700 dark:text-luxury-silver">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $collection->is_featured))>
                    <span>Featured</span>
                </label>
                <label class="inline-flex items-center gap-2 text-sm text-gray-700 dark:text-luxury-silver">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $collection->is_active))>
                    <span>Active</span>
                </label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4">
                <a href="{{ route('admin.collections.index') }}" class="text-sm text-gray-600 dark:text-luxury-silver underline">
                    Cancel
                </a>
                <button type="submit"
                        class="bg-luxury-gold text-luxury-black px-6 py-2 text-sm tracking-wide">
                    Update Collection
                </button>
            </div>
        </form>
    </div>
</section>
@endsection

