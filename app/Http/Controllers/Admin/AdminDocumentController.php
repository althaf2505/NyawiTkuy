<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Services\ActivityLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminDocumentController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $scope = $request->query('scope');

        $documents = Document::query()
<<<<<<< HEAD
<<<<<<< HEAD
=======
            ->where(fn ($q) => $q->whereHas('business')->orWhereHas('product'))
>>>>>>> 5b37df9 (Perbaikan)
=======
            ->where(fn ($q) => $q->whereHas('business')->orWhereHas('product'))
>>>>>>> e97a005 (update penampilan)
            ->with(['business', 'product.exporter', 'uploader', 'verifier'])
            ->when($status, fn ($q) => $q->where('verification_status', $status))
            ->when($scope === 'business', fn ($q) => $q->whereNotNull('business_id'))
            ->when($scope === 'product', fn ($q) => $q->whereNotNull('product_id'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.documents.index', compact('documents', 'status', 'scope'));
    }

    public function verify(Request $request, Document $document): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'in:approve,reject'],
            'is_public' => ['sometimes', 'boolean'],
            'rejection_reason' => ['required_if:action,reject', 'nullable', 'string', 'max:1000'],
        ]);

        if ($validated['action'] === 'approve') {
            $document->update([
                'verification_status' => 'approved',
                'is_public' => $request->boolean('is_public', $document->is_public),
                'rejection_reason' => null,
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
            ]);

            ActivityLogger::log('admin.document_approved', "Admin approved document '{$document->title}'.", $document);

<<<<<<< HEAD
            return back()->with('success', "Dokumen '{$document->title}' telah disetujui.");
=======
            return back()->with('success', __('admin.doc_approved', ['title' => $document->title]));
>>>>>>> e97a005 (update penampilan)
        }

        $document->update([
            'verification_status' => 'rejected',
            'is_public' => false,
            'rejection_reason' => $validated['rejection_reason'],
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
        ]);

        ActivityLogger::log('admin.document_rejected', "Admin rejected document '{$document->title}'.", $document, ['reason' => $validated['rejection_reason']]);

<<<<<<< HEAD
        return back()->with('success', "Dokumen '{$document->title}' ditolak.");
=======
        return back()->with('success', __('admin.doc_rejected', ['title' => $document->title]));
>>>>>>> e97a005 (update penampilan)
    }

    public function download(Document $document): StreamedResponse
    {
        $disk = Storage::disk('private')->exists($document->file_path) ? 'private' : 'public';
        abort_unless(Storage::disk($disk)->exists($document->file_path), 404);

        return Storage::disk($disk)->download(
            $document->file_path,
            $document->title.'.'.pathinfo($document->file_path, PATHINFO_EXTENSION)
        );
    }
}
