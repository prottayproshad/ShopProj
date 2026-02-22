<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = ProductCategory::withCount('products')->orderBy('sort_order')->paginate(20);
        return view('super.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'sort_order' => 'integer|min:0',
        ]);
        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);
        ProductCategory::create($data);
        return redirect()->route('super.categories.index')->with('success', 'Category created.');
    }

    public function update(Request $request, ProductCategory $category)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'sort_order' => 'integer|min:0',
        ]);
        if (!empty($data['slug'])) {
            $data['slug'] = Str::slug($data['slug']);
        }
        $category->update($data);
        return redirect()->route('super.categories.index')->with('success', 'Category updated.');
    }

    public function destroy(ProductCategory $category)
    {
        if ($category->products()->exists()) {
            return back()->with('error', 'Category has products. Reassign or delete them first.');
        }
        $category->delete();
        return redirect()->route('super.categories.index')->with('success', 'Category deleted.');
    }
}
