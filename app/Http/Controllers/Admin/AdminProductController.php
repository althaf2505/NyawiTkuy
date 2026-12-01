<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\ActivityLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminProductController extends Controller
{
    public function index(Request $request): View
    {
        $verification = $request->query('verification');
        $search = trim((string) $request->query('q'));

        $products = Product::query()
            ->with(['exporter', 'category', 'verifier'])
            ->when($verification, fn ($q) => $q->where('verification_status', $verification))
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

        return view('admin.products.index', compact('products', 'verification', 'search'));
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
        ]);

        if ($validated['action'] === 'approve') {
            if (! $product->exporter || ! $product->exporter->isApproved()) {
                return back()->withErrors(['product' => 'Perusahaan eksportir produk ini belum diverifikasi/disetujui.']);
            }

            $product->update([
                'verification_status' => 'approved',
                'status' => 'approved',
                'rejection_reason' => null,
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
            ]);

            ActivityLogger::log('admin.product_approved', "Admin approved product {$product->name} ({$product->sku}).", $product);

            return back()->with('success', "Produk {$product->name} disetujui dan kini tampil di katalog publik.");
        }

        $product->update([
            'verification_status' => 'rejected',
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
        ]);

        ActivityLogger::log('admin.product_rejected', "Admin rejected product {$product->name} ({$product->sku}).", $product, ['reason' => $validated['rejection_reason']]);

        return back()->with('success', "Produk {$product->name} ditolak dengan catatan revisi.");
    }
}
