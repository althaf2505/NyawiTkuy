<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class BuyerProfileController extends Controller
{
    public function show(Request $request): View
    {
        return view('buyer.settings', [
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'company_name' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:50'],
            'business_address' => ['nullable', 'string', 'max:2000'],
        ]);

        $request->user()->update($validated);

<<<<<<< HEAD
        return back()->with('success', 'Profil perusahaan & akun Buyer berhasil diperbarui.');
=======
        return back()->with('success', __('buyer.profile_updated'));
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
