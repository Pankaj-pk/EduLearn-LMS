<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount(['courses' => function ($q) {
            $q->where('status', 'published');
        }])->orderBy('name')->paginate(5);

        return view('admin.categories.index', compact('categories'));
    }
    public function store(Request $r)
    {
        $r->validate(['name' => 'required|string|max:100', 'icon' => 'nullable|string']);
        Category::create(['name' => $r->name, 'slug' => Str::slug($r->name), 'icon' => $r->icon ?? 'fas fa-book', 'description' => $r->description, 'is_active' => true]);
        return back()->with('success', 'Category created.');
    }
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        $categories = Category::withCount(['courses' => fn($q) => $q->where('status', 'published')])
            ->orderBy('name')
            ->paginate(5);
        return view('admin.categories.index', compact('category', 'categories'));
    }
    public function update(Request $r, $id)
    {
        $r->validate(['name' => 'required|string|max:100']);
        Category::findOrFail($id)->update(['name' => $r->name, 'slug' => Str::slug($r->name), 'icon' => $r->icon ?? 'fas fa-book', 'description' => $r->description, 'is_active' => $r->boolean('is_active', true)]);
        return back()->with('success', 'Category updated.');
    }
    public function destroy($id)
    {
        Category::findOrFail($id)->delete();
        return back()->with('success', 'Category deleted.');
    }
}
