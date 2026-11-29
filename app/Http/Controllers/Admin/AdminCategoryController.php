<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminCategoryController extends Controller
{
    public function index(): View
    {
        $categories = Product::query()
            ->select('category')
            ->selectRaw('count(*) as total_products')
            ->selectRaw('sum(case when is_active = true then 1 else 0 end) as active_products')
            ->groupBy('category')
            ->orderBy('category')
            ->get();

        return view('admin.categories.index', [
            'categories' => $categories,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'old_category' => ['required', 'string', 'max:100'],
            'new_category' => ['required', 'string', 'max:100'],
        ]);

        Product::query()
            ->where('category', $validated['old_category'])
            ->update(['category' => $validated['new_category']]);

        return back()->with('success', "Kategori '{$validated['old_category']}' berhasil diperbarui menjadi '{$validated['new_category']}'.");
    }
}
