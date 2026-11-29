<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderDocument;
use App\Models\Product;
use App\Models\ProductDocument;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminDocumentController extends Controller
{
    /**
     * Store a trade or compliance document for a product.
     */
    public function storeProductDocument(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'document_type' => ['required', 'string', 'max:100'],
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:10240'], // 10MB
            'is_public' => ['nullable', 'boolean'],
        ]);

        $file = $request->file('file');
        $path = $file->store('product-documents', 'public');

        $product->documents()->create([
            'title' => $validated['title'],
            'document_type' => $validated['document_type'],
            'file_path' => $path,
            'file_size' => $file->getSize(),
            'is_public' => $request->boolean('is_public', true),
        ]);

        return back()->with('success', 'Dokumen produk berhasil diunggah.');
    }

    /**
     * Delete a product document.
     */
    public function destroyProductDocument(ProductDocument $document): RedirectResponse
    {
        if (Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        $document->delete();

        return back()->with('success', 'Dokumen produk berhasil dihapus.');
    }

    /**
     * Store an export or shipping document for an order.
     */
    public function storeOrderDocument(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'document_type' => ['required', 'string', 'max:100'],
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:10240'], // 10MB
        ]);

        $file = $request->file('file');
        $path = $file->store('order-documents', 'private');

        $order->documents()->create([
            'title' => $validated['title'],
            'document_type' => $validated['document_type'],
            'file_path' => $path,
            'file_size' => $file->getSize(),
        ]);

        return back()->with('success', 'Dokumen ekspor pesanan berhasil diunggah.');
    }

    /**
     * Delete an order document.
     */
    public function destroyOrderDocument(OrderDocument $document): RedirectResponse
    {
        if (Storage::disk('private')->exists($document->file_path)) {
            Storage::disk('private')->delete($document->file_path);
        }

        $document->delete();

        return back()->with('success', 'Dokumen pesanan berhasil dihapus.');
    }

    /**
     * Download order document for admin.
     */
    public function downloadOrderDocument(OrderDocument $document): StreamedResponse
    {
        abort_unless(Storage::disk('private')->exists($document->file_path), 404);

        return Storage::disk('private')->download(
            $document->file_path,
            $document->title . '.' . pathinfo($document->file_path, PATHINFO_EXTENSION)
        );
    }
}
