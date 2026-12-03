<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\ActivityLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminCategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->withCount(['products', 'products as approved_products_count' => fn ($q) => $q->where('verification_status', 'approved')->where('status', 'approved')])
            ->orderBy('name')
            ->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:categories,name'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $category = Category::query()->create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLogger::log('admin.category_created', "Admin created product category {$category->name}.", $category);

<<<<<<< HEAD
        return back()->with('success', "Kategori {$category->name} berhasil ditambahkan.");
=======
        return back()->with('success', __('admin.category_created', ['name' => $category->name]));
>>>>>>> e97a005 (update penampilan)
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique('categories', 'name')->ignore($category->id)],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $category->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        ActivityLogger::log('admin.category_updated', "Admin updated category {$category->name}.", $category);

<<<<<<< HEAD
        return back()->with('success', "Kategori {$category->name} berhasil diperbarui.");
=======
        return back()->with('success', __('admin.category_updated', ['name' => $category->name]));
>>>>>>> e97a005 (update penampilan)
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
<<<<<<< HEAD
            return back()->withErrors(['category' => 'Kategori yang masih memiliki produk tidak dapat dihapus.']);
=======
            return back()->withErrors(['category' => __('admin.category_has_products')]);
>>>>>>> e97a005 (update penampilan)
        }

        $name = $category->name;
        $category->delete();

<<<<<<< HEAD
        return back()->with('success', "Kategori {$name} berhasil dihapus.");
=======
        return back()->with('success', __('admin.category_deleted', ['name' => $name]));
>>>>>>> e97a005 (update penampilan)
    }
}
