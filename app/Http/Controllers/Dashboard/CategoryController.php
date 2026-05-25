<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $categories = Category::query()->latest()->get();

        return view('dashboard.categories.index', [
            'categories' => $categories,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.categories.create', [
            'category' => new Category(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryRequest $request)
    {
        $data = $request->validated();

        $slug = Str::slug($data['name']);
        if (Category::query()->where('slug', $slug)->exists()) {
            $slug = $slug . '-' . time();
        }

        $data['slug'] = $slug;

        Category::create($data);

        return redirect()->route('dashboard.categories.index')
            ->with('status', 'Category created!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $category = Category::findOrFail($id);

        return view('dashboard.categories.edit', [
            'category' => $category,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategoryRequest $request, string $id)
    {
        $category = Category::findOrFail($id);

        $data = $request->validated();

        if (empty($category->slug) || $category->name !== $data['name']) {
            $slug = Str::slug($data['name']);
            if (Category::query()->where('slug', $slug)->where('id', '!=', $id)->exists()) {
                $slug = $slug . '-' . time();
            }
            $data['slug'] = $slug;
        }

        $category->update($data);

        return redirect()->route('dashboard.categories.index')
            ->with('status', 'Category updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);

        // Optionally, you might want to reassign or block deletion if posts exist.
        $category->delete();

        return redirect()->route('dashboard.categories.index')
            ->with('status', 'Category deleted!');
    }
}
