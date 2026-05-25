<x-layout title="Categories">
    <main class="flex-grow pt-24 w-full max-w-container-max mx-auto px-gutter py-12">
        @if (session()->has('status'))
            <div class="p-2 bg-green-300 text-green-800 mb-6">
                {{ session()->get('status') }}
            </div>
        @endif

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
            <div>
                <h1 class="font-display-lg text-display-lg text-on-background mb-2">Manage Categories</h1>
                <p class="text-on-surface-variant max-w-lg font-ui-label text-ui-label">Create and update your content
                    categories to organize posts and simplify editorial workflows.</p>
            </div>
            <a href="{{ route('dashboard.categories.create') }}"
                class="bg-primary-container text-on-primary px-6 py-3 rounded-lg font-ui-button text-ui-button flex items-center gap-2 hover:opacity-90 active:scale-95 transition-all shadow-sm">
                <span class="material-symbols-outlined text-[20px]">add</span>
                Create Category
            </a>
        </div>

        <div class="space-y-4">
            @forelse ($categories as $category)
                <div
                    class="bg-surface-container-lowest p-5 rounded-xl border border-outline-variant hover:border-primary transition-all group">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                        <div>
                            <h2 class="font-headline-sm text-[20px]">{{ $category->name }}</h2>
                            <p class="text-metadata font-metadata text-on-surface-variant mt-2">
                                {{ $category->description ?? 'No description provided.' }}</p>
                        </div>

                        <div
                            class="md:col-span-2 flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            <a href="{{ route('dashboard.categories.edit', $category->id) }}"
                                class="p-2 text-on-surface-variant hover:bg-surface-container hover:text-primary rounded-lg transition-all"
                                title="Edit">
                                <span class="material-symbols-outlined" data-icon="edit">edit</span>
                            </a>
                            <button type="button"
                                onclick="if (confirm('Delete category {{ addslashes($category->name) }}?')) { document.getElementById('delete-category-{{ $category->id }}').submit(); }"
                                class="p-2 text-on-surface-variant hover:bg-surface-container rounded-lg transition-all"
                                title="Delete">
                                <span class="material-symbols-outlined" data-icon="delete">delete</span>
                            </button>
                        </div>
                    </div>
                    <form id="delete-category-{{ $category->id }}"
                        action="{{ route('dashboard.categories.destroy', $category->id) }}" method="POST"
                        class="hidden">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            @empty
                <div
                    class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant text-on-surface-variant">
                    No categories yet. Start by creating one.
                </div>
            @endforelse
        </div>
    </main>
</x-layout>
