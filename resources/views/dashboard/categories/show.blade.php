<x-layout title="Category Details">
    <main class="flex-grow pt-24 w-full max-w-container-max mx-auto px-gutter py-12">
        <div class="bg-surface-container-lowest p-8 rounded-xl border border-outline-variant">
            <h1 class="font-display-lg text-display-lg text-on-background mb-4">{{ $category->name }}</h1>
            <p class="text-on-surface-variant mb-4">{{ $category->description ?? 'No description available.' }}</p>
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <strong class="block text-sm text-on-surface-variant mb-1">Slug</strong>
                    <p class="text-on-surface">{{ $category->slug }}</p>
                </div>
                <div>
                    <strong class="block text-sm text-on-surface-variant mb-1">Parent Category</strong>
                    <p class="text-on-surface">{{ $category->parent?->name ?? 'None' }}</p>
                </div>
            </div>
            <div class="mt-8 flex gap-3">
                <a href="{{ route('dashboard.categories.edit', $category->id) }}"
                    class="px-4 py-3 bg-surface-container text-on-surface rounded-lg border border-outline-variant hover:border-primary transition-all">Edit</a>
                <a href="{{ route('dashboard.categories.index') }}"
                    class="px-4 py-3 bg-surface-container text-on-surface rounded-lg border border-outline-variant hover:border-primary transition-all">Back
                    to list</a>
            </div>
        </div>
    </main>
</x-layout>
