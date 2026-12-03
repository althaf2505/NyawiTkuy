<?php

namespace App\Http\Controllers\Exporter;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class ExporterProfileController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user();
        $business = $user->business()->with('verifier')->firstOrFail();

<<<<<<< HEAD
        return view('exporter.profile', compact('user', 'business'));
=======
        return view('exporter.settings', compact('user', 'business'));
>>>>>>> e97a005 (update penampilan)
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $business = $user->business()->firstOrFail();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'business_name' => ['required', 'string', 'max:255'],
            'business_type' => ['required', 'string', 'max:100'],
            'legal_number' => ['required', 'string', 'max:120'],
            'country' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:2000'],
            'business_email' => ['nullable', 'email', 'max:255'],
            'business_phone' => ['nullable', 'string', 'max:50'],
            'website' => ['nullable', 'url', 'max:255'],
            'description' => ['nullable', 'string', 'max:3000'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $logoPath = $business->logo;
        if ($request->hasFile('logo')) {
            if ($logoPath && ! str_starts_with($logoPath, 'http')) {
                Storage::disk('public')->delete($logoPath);
            }
            $logoPath = $request->file('logo')->store('logos', 'public');
        }

        $user->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'company_name' => $validated['business_name'],
            'country' => $validated['country'],
            'business_address' => $validated['address'],
        ]);

        $business->update([
            'business_name' => $validated['business_name'],
            'business_type' => $validated['business_type'],
            'legal_number' => $validated['legal_number'],
            'country' => $validated['country'],
            'address' => $validated['address'],
            'business_email' => $validated['business_email'] ?? $business->business_email,
            'business_phone' => $validated['business_phone'] ?? $business->business_phone,
            'website' => $validated['website'] ?? null,
            'description' => $validated['description'] ?? null,
            'logo' => $logoPath,
        ]);

        ActivityLogger::log('exporter.profile_updated', "Exporter {$business->business_name} updated company profile.", $business);

<<<<<<< HEAD
        return back()->with('success', 'Profil perusahaan berhasil diperbarui.');
=======
        return back()->with('success', __('exporter.profile_updated'));
>>>>>>> e97a005 (update penampilan)
    }

    public function resubmitVerification(Request $request): RedirectResponse
    {
        $user = $request->user();
        $business = $user->business()->firstOrFail();

        if ($business->verification_status !== 'rejected') {
<<<<<<< HEAD
            return back()->withErrors(['verification' => 'Pengajuan ulang hanya tersedia jika status perusahaan ditolak.']);
=======
            return back()->withErrors(['verification' => __('exporter.resubmit_only_rejected')]);
>>>>>>> e97a005 (update penampilan)
        }

        $business->update([
            'verification_status' => 'pending',
            'rejection_reason' => null,
        ]);

        $user->update(['status' => 'pending']);

        ActivityLogger::log('exporter.resubmitted', "Exporter {$business->business_name} resubmitted profile and documents for verification.", $business);

<<<<<<< HEAD
        return back()->with('success', 'Profil & dokumen perusahaan telah dikirim ulang untuk verifikasi Admin.');
=======
        return back()->with('success', __('exporter.resubmitted'));
>>>>>>> e97a005 (update penampilan)
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

<<<<<<< HEAD
        return back()->with('success', 'Kata sandi berhasil diperbarui.');
=======
        return back()->with('success', __('buyer.password_updated'));
>>>>>>> e97a005 (update penampilan)
    }
}
