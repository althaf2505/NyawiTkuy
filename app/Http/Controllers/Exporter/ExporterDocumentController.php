<?php

namespace App\Http\Controllers\Exporter;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Services\ActivityLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExporterDocumentController extends Controller
{
    public function index(Request $request): View
    {
        $business = $request->user()->business()->firstOrFail();

        $documents = Document::query()
            ->where(function ($q) use ($business): void {
                $q->where('business_id', $business->id)
                    ->orWhereHas('product', fn ($pq) => $pq->where('exporter_id', $business->id));
            })
            ->with(['product', 'verifier'])
            ->latest()
            ->paginate(12);

        $products = $business->products()->orderBy('name')->get();

        return view('exporter.documents.index', compact('business', 'documents', 'products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $business = $request->user()->business()->firstOrFail();

        $validated = $request->validate([
            'scope' => ['required', 'in:business,product'],
            'product_id' => ['required_if:scope,product', 'nullable', 'exists:products,id'],
            'title' => ['required', 'string', 'max:255'],
            'document_type' => ['required', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'is_public' => ['sometimes', 'boolean'],
            'document_file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $productId = null;
        $businessId = null;

        if ($validated['scope'] === 'product') {
            $product = $business->products()->findOrFail($validated['product_id']);
            $productId = $product->id;
        } else {
            $businessId = $business->id;
        }

        $file = $request->file('document_file');
        $filePath = $file->store('documents/exporter', 'private');

        $document = Document::query()->create([
            'business_id' => $businessId,
            'product_id' => $productId,
            'uploaded_by' => $request->user()->id,
            'title' => $validated['title'],
            'document_type' => $validated['document_type'],
            'file_path' => $filePath,
            'file_size' => $file->getSize(),
            'notes' => $validated['notes'] ?? null,
            'is_public' => (bool) ($validated['is_public'] ?? false),
            'verification_status' => 'pending',
        ]);

        ActivityLogger::log('document.uploaded', "Exporter {$business->business_name} uploaded document: {$document->title}.", $document);

<<<<<<< HEAD
        return back()->with('success', 'Dokumen berhasil diunggah dan menunggu pemeriksaan Admin.');
=======
        return back()->with('success', __('exporter.doc_uploaded'));
>>>>>>> e97a005 (update penampilan)
    }

    public function download(Document $document): StreamedResponse
    {
        Gate::authorize('view', $document);

        abort_unless(Storage::disk('private')->exists($document->file_path), 404);

        return Storage::disk('private')->download(
            $document->file_path,
            $document->title.'.'.pathinfo($document->file_path, PATHINFO_EXTENSION)
        );
    }

    public function destroy(Document $document): RedirectResponse
    {
        Gate::authorize('delete', $document);

        Storage::disk('private')->delete($document->file_path);
        $document->delete();

<<<<<<< HEAD
        return back()->with('success', 'Dokumen berhasil dihapus.');
=======
        return back()->with('success', __('exporter.doc_deleted'));
>>>>>>> e97a005 (update penampilan)
    }
}
