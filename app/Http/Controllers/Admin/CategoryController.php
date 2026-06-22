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
        $categories = Category::latest()->paginate(10);

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255'
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'status' => $request->status ?? 1,
            'featured' => $request->featured ? 1 : 0,
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category Created Successfully');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|max:255'
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'status' => $request->status ?? 1,
            'featured' => $request->featured ? 1 : 0,
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category Updated Successfully');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category Deleted Successfully');
    }

    public function trash()
    {
        $categories = Category::onlyTrashed()
            ->latest()
            ->paginate(10);

        return view(
            'admin.categories.trash',
            compact('categories')
        );
    }

    public function restore($id)
    {
        Category::onlyTrashed()
            ->findOrFail($id)
            ->restore();

        return redirect()
            ->route('categories.trash')
            ->with(
                'success',
                'Category Restored Successfully'
            );
    }

    public function forceDelete($id)
    {
        $category = Category::withTrashed()
            ->findOrFail($id);

        if ($category->products()->count() > 0) {

            return back()->with(
                'error',
                'This category contains products.'
            );
        }

        $category->forceDelete();

        return redirect()
            ->route('categories.trash')
            ->with(
                'success',
                'Category Permanently Deleted'
            );
    }
}