<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
<<<<<<< HEAD
=======
use Illuminate\Support\Facades\DB;
>>>>>>> 5b37df9 (Perbaikan)

class AdminUserController extends Controller
{
    public function index(Request $request): View
    {
        $role = $request->query('role');
        $status = $request->query('status');
        $search = trim((string) $request->query('q'));

        $users = User::query()
<<<<<<< HEAD
            ->with('business')
=======
            ->with(['business' => fn ($q) => $q->withCount(['products', 'orders'])])
            ->withCount(['inquiries', 'orders'])
>>>>>>> 5b37df9 (Perbaikan)
            ->when($role, fn ($q) => $q->where('role', $role))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($q) use ($search): void {
                    $q->where('name', 'ilike', "%{$search}%")
                        ->orWhere('email', 'ilike', "%{$search}%")
                        ->orWhere('company_name', 'ilike', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'role', 'status', 'search'));
    }

    public function updateStatus(Request $request, User $user): RedirectResponse
    {
        if ($user->isAdmin()) {
            return back()->withErrors(['user' => 'Status akun Administrator tidak dapat diubah melalui panel ini.']);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected,suspended'],
        ]);

<<<<<<< HEAD
        $user->update(['status' => $validated['status']]);

        ActivityLogger::log('admin.user_status_updated', "Admin changed user {$user->email} status to {$validated['status']}.", $user);

        return back()->with('success', "Status pengguna {$user->name} diperbarui menjadi {$validated['status']}.");
=======
        DB::transaction(function () use ($user, $validated, $request): void {
            $user->update(['status' => $validated['status']]);

            // Synchronize linked Exporter Business verification status so User Management,
            // Exporter Verification, and Public Catalog stay 100% consistent.
            if ($user->isExporter() && $user->business) {
                $businessUpdate = [
                    'verification_status' => $validated['status'],
                    'verified_by' => $request->user()->id,
                    'verified_at' => now(),
                ];

                if ($validated['status'] === 'approved') {
                    $businessUpdate['rejection_reason'] = null;
                } elseif (in_array($validated['status'], ['rejected', 'suspended'], true) && blank($user->business->rejection_reason)) {
                    $businessUpdate['rejection_reason'] = 'Status diubah melalui User Management oleh Admin.';
                }

                $user->business->update($businessUpdate);
            }

            ActivityLogger::log(
                'admin.user_status_updated',
                "Admin changed user {$user->email} status to {$validated['status']}.",
                $user
            );
        });

        return back()->with('success', "Status pengguna {$user->name} (dan profil terkait) diperbarui menjadi {$validated['status']}.");
>>>>>>> 5b37df9 (Perbaikan)
    }
}
