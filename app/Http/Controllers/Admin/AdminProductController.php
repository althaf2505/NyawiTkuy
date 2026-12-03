<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Services\ActivityLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
<<<<<<< HEAD
<<<<<<< HEAD
=======
use Illuminate\Support\Facades\DB;
>>>>>>> 5b37df9 (Perbaikan)
=======
use Illuminate\Support\Facades\DB;
>>>>>>> e97a005 (update penampilan)

class AdminProductController extends Controller
{
    public function index(Request $request): View
    {
        $verification = $request->query('verification');
<<<<<<< HEAD
<<<<<<< HEAD
=======
        $categoryId = $request->query('category_id');
        $exporterId = $request->query('exporter_id');
>>>>>>> 5b37df9 (Perbaikan)
=======
        $categoryId = $request->query('category_id');
        $exporterId = $request->query('exporter_id');
>>>>>>> e97a005 (update penampilan)
        $search = trim((string) $request->query('q'));

        $products = Product::query()
            ->with(['exporter', 'category', 'verifier'])
            ->when($verification, fn ($q) => $q->where('verification_status', $verification))
<<<<<<< HEAD
<<<<<<< HEAD
=======
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->when($exporterId, fn ($q) => $q->where('exporter_id', $exporterId))
>>>>>>> 5b37df9 (Perbaikan)
=======
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->when($exporterId, fn ($q) => $q->where('exporter_id', $exporterId))
>>>>>>> e97a005 (update penampilan)
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($q) use ($search): void {
                    $q->where('name', 'ilike', "%{$search}%")
                        ->orWhere('sku', 'ilike', "%{$search}%")
                        ->orWhereHas('exporter', fn ($eq) => $eq->where('business_name', 'ilike', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

<<<<<<< HEAD
<<<<<<< HEAD
        return view('admin.products.index', compact('products', 'verification', 'search'));
=======
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.products.index', compact('products', 'verification', 'categoryId', 'exporterId', 'search', 'categories'));
>>>>>>> 5b37df9 (Perbaikan)
=======
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.products.index', compact('products', 'verification', 'categoryId', 'exporterId', 'search', 'categories'));
>>>>>>> e97a005 (update penampilan)
    }

    public function show(Product $product): View
    {
        $product->load(['exporter.user', 'category', 'documents.verifier', 'verifier']);

        return view('admin.products.show', compact('product'));
    }

    public function moderate(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'in:approve,reject'],
            'rejection_reason' => ['required_if:action,reject', 'nullable', 'string', 'max:1000'],
<<<<<<< HEAD
<<<<<<< HEAD
=======
            'approve_documents' => ['sometimes', 'boolean'],
>>>>>>> 5b37df9 (Perbaikan)
=======
            'approve_documents' => ['sometimes', 'boolean'],
>>>>>>> e97a005 (update penampilan)
        ]);

        if ($validated['action'] === 'approve') {
            if (! $product->exporter || ! $product->exporter->isApproved()) {
<<<<<<< HEAD
                return back()->withErrors(['product' => 'Perusahaan eksportir produk ini belum diverifikasi/disetujui.']);
            }

<<<<<<< HEAD
            $product->update([
                'verification_status' => 'approved',
                'status' => 'approved',
                'rejection_reason' => null,
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
            ]);

            ActivityLogger::log('admin.product_approved', "Admin approved product {$product->name} ({$product->sku}).", $product);
=======
            if (! $product->category || ! $product->category->is_active) {
                return back()->withErrors(['product' => 'Kategori produk ini sedang nonaktif. Aktifkan kategori terlebih dahulu.']);
=======
                return back()->withErrors(['product' => __('admin.product_exporter_unverified')]);
            }

            if (! $product->category || ! $product->category->is_active) {
                return back()->withErrors(['product' => __('admin.product_category_inactive')]);
>>>>>>> e97a005 (update penampilan)
            }

            DB::transaction(function () use ($product, $request): void {
                $product->update([
                    'verification_status' => 'approved',
                    'status' => 'approved',
                    'rejection_reason' => null,
                    'verified_by' => $request->user()->id,
                    'verified_at' => now(),
                ]);

                if ($request->boolean('approve_documents', true)) {
                    $product->documents()
                        ->where('verification_status', 'pending')
                        ->update([
                            'verification_status' => 'approved',
                            'verified_by' => $request->user()->id,
                            'verified_at' => now(),
                            'rejection_reason' => null,
                        ]);
                }

                ActivityLogger::log('admin.product_approved', "Admin approved product {$product->name} ({$product->sku}).", $product);
            });
<<<<<<< HEAD
>>>>>>> 5b37df9 (Perbaikan)

            return back()->with('success', "Produk {$product->name} disetujui dan kini tampil di katalog publik.");
=======

            return back()->with('success', __('admin.product_approved', ['name' => $product->name]));
>>>>>>> e97a005 (update penampilan)
        }

        $product->update([
            'verification_status' => 'rejected',
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
        ]);

        ActivityLogger::log('admin.product_rejected', "Admin rejected product {$product->name} ({$product->sku}).", $product, ['reason' => $validated['rejection_reason']]);
<<<<<<< HEAD
<<<<<<< HEAD

        return back()->with('success', "Produk {$product->name} ditolak dengan catatan revisi.");
=======

        return back()->with('success', "Produk {$product->name} ditolak dengan catatan revisi.");
=======

        return back()->with('success', __('admin.product_rejected', ['name' => $product->name]));
>>>>>>> e97a005 (update penampilan)
    }

    public function destroy(Product $product): RedirectResponse
    {
        $exporterName = $product->exporter?->business_name ?? '-';
        $productName = $product->name;
        $productSku = $product->sku;

        DB::transaction(function () use ($product, $exporterName, $productName, $productSku): void {
            $product->documents()->delete();
            $product->update(['status' => 'inactive']);
            $product->delete();

            ActivityLogger::log(
                'admin.product_deleted',
                "Admin deleted product {$productName} ({$productSku}) from {$exporterName}.",
                $product
            );
        });

        return redirect()->route('admin.products.index')
<<<<<<< HEAD
            ->with('success', "Produk {$productName} dari {$exporterName} berhasil dihapus dan jumlah produk diperbarui.");
>>>>>>> 5b37df9 (Perbaikan)
=======
            ->with('success', __('admin.product_deleted', ['product' => $productName, 'exporter' => $exporterName]));
>>>>>>> e97a005 (update penampilan)
    }
}
