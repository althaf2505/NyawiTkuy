<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Services\ActivityLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminExporterController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $search = trim((string) $request->query('q'));

        $businesses = Business::query()
            ->with(['user', 'verifier'])
            ->withCount(['products', 'documents', 'orders'])
            ->when($status, fn ($q) => $q->where('verification_status', $status))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($q) use ($search): void {
                    $q->where('business_name', 'ilike', "%{$search}%")
                        ->orWhere('legal_number', 'ilike', "%{$search}%")
                        ->orWhere('country', 'ilike', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.exporters.index', compact('businesses', 'status', 'search'));
    }

    public function show(Business $business): View
    {
<<<<<<< HEAD
<<<<<<< HEAD
        $business->load(['user', 'verifier', 'documents.verifier', 'products.category']);
=======
=======
>>>>>>> e97a005 (update penampilan)
        $business->load([
            'user',
            'verifier',
            'documents.verifier',
            'products.category',
            'orders' => fn ($q) => $q->with(['buyer', 'product'])->latest()->take(10),
        ]);
<<<<<<< HEAD
>>>>>>> 5b37df9 (Perbaikan)
=======
>>>>>>> e97a005 (update penampilan)

        return view('admin.exporters.show', compact('business'));
    }

    public function verify(Request $request, Business $business): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'in:approve,reject,suspend'],
            'rejection_reason' => ['required_if:action,reject,suspend', 'nullable', 'string', 'max:1000'],
<<<<<<< HEAD
<<<<<<< HEAD
=======
            'approve_documents' => ['sometimes', 'boolean'],
>>>>>>> 5b37df9 (Perbaikan)
=======
            'approve_documents' => ['sometimes', 'boolean'],
>>>>>>> e97a005 (update penampilan)
        ]);

        DB::transaction(function () use ($business, $validated, $request): void {
            if ($validated['action'] === 'approve') {
                $business->update([
                    'verification_status' => 'approved',
                    'rejection_reason' => null,
                    'verified_by' => $request->user()->id,
                    'verified_at' => now(),
                ]);

                $business->user->update(['status' => 'approved']);

<<<<<<< HEAD
<<<<<<< HEAD
                // Approve pending legality documents uploaded during registration if desired or keep for separate review
=======
=======
>>>>>>> e97a005 (update penampilan)
                if ($request->boolean('approve_documents', true)) {
                    $business->documents()
                        ->where('verification_status', 'pending')
                        ->update([
                            'verification_status' => 'approved',
                            'verified_by' => $request->user()->id,
                            'verified_at' => now(),
                            'rejection_reason' => null,
                        ]);
                }

<<<<<<< HEAD
>>>>>>> 5b37df9 (Perbaikan)
=======
>>>>>>> e97a005 (update penampilan)
                ActivityLogger::log('admin.exporter_approved', "Admin approved exporter {$business->business_name}.", $business);
            } elseif ($validated['action'] === 'reject') {
                $business->update([
                    'verification_status' => 'rejected',
                    'rejection_reason' => $validated['rejection_reason'],
                    'verified_by' => $request->user()->id,
                    'verified_at' => now(),
                ]);

                $business->user->update(['status' => 'rejected']);

                ActivityLogger::log('admin.exporter_rejected', "Admin rejected exporter {$business->business_name}.", $business, ['reason' => $validated['rejection_reason']]);
            } else {
                $business->update([
                    'verification_status' => 'suspended',
                    'rejection_reason' => $validated['rejection_reason'],
                    'verified_by' => $request->user()->id,
                    'verified_at' => now(),
                ]);

                $business->user->update(['status' => 'suspended']);

                ActivityLogger::log('admin.exporter_suspended', "Admin suspended exporter {$business->business_name}.", $business, ['reason' => $validated['rejection_reason']]);
            }
        });

<<<<<<< HEAD
<<<<<<< HEAD
        return back()->with('success', "Status verifikasi perusahaan {$business->business_name} berhasil diperbarui.");
=======
        return back()->with('success', "Status verifikasi perusahaan {$business->business_name} dan akun terkait berhasil diperbarui.");
>>>>>>> 5b37df9 (Perbaikan)
=======
        return back()->with('success', __('admin.exporter_verified', ['name' => $business->business_name]));
>>>>>>> e97a005 (update penampilan)
    }
}
