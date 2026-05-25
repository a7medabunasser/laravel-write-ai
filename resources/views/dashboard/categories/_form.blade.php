<form action="{{ $action ?? route('dashboard.categories.store') }}" method="POST">
    @csrf
    @method($method ?? 'POST')

    <main class="pt-24 pb-32 flex flex-col max-w-container-max mx-auto px-gutter gap-12">
        <div class="bg-surface-container-lowest p-8 rounded-xl border border-outline-variant w-full">
            @if ($errors->any())
                <div class="text-red-800 mb-4 border border-red-900 bg-red-300 p-4">
                    @foreach ($errors->all() as $message)
                        <p>{{ $message }}</p>
                    @endforeach
                </div>
            @endif

            <div class="space-y-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-on-surface mb-2">Category Name</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $category->name) }}"
                        class="w-full bg-transparent border border-outline-variant rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary focus:border-primary transition-all text-on-surface" />
                    @error('name')
                        <p class="text-red-800 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-on-surface mb-2">Description</label>
                    <textarea id="description" name="description" rows="4"
                        class="w-full bg-transparent border border-outline-variant rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary focus:border-primary transition-all text-on-surface">{{ old('description', $category->description) }}</textarea>
                    @error('description')
                        <p class="text-red-800 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="bg-primary text-on-primary px-6 py-3 rounded-lg font-ui-label text-ui-label hover:bg-primary-hover transition-colors">
                    {{ $button ?? 'Save Category' }}
                </button>
            </div>
        </div>
    </main>
</form>
