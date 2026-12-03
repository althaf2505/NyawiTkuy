<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\RegisterBuyerRequest;
use App\Http\Requests\Auth\RegisterExporterRequest;
use App\Models\Business;
use App\Models\Document;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function createLogin(Request $request): View
    {
        $this->storeRedirectTarget($request);

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $key = Str::lower($credentials['email']).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            return back()->withErrors([
                'email' => __('auth.too_many_attempts', ['seconds' => $seconds]),
            ])->onlyInput('email');
        }

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($key, 60);

            return back()->withErrors([
<<<<<<< HEAD
                'email' => 'Email atau kata sandi tidak sesuai.',
=======
                'email' => __('auth.invalid_credentials'),
>>>>>>> e97a005 (update penampilan)
            ])->onlyInput('email');
        }

        /** @var User $user */
        $user = $request->user();

        if ($user->status === 'suspended') {
            Auth::logout();

            return back()->withErrors([
<<<<<<< HEAD
                'email' => 'Akun Anda sedang ditangguhkan. Hubungi administrator PalmTrade.',
=======
                'email' => __('auth.account_suspended'),
>>>>>>> e97a005 (update penampilan)
            ])->onlyInput('email');
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        ActivityLogger::log('auth.login', "{$user->name} ({$user->role}) logged in.", $user, [], $user->id);

        if ($user->isBuyer()) {
            $redirectTarget = $request->session()->pull('palmtrade_redirect_to');
            if ($redirectTarget && $this->isSafeInternalPath($redirectTarget)) {
                return redirect($redirectTarget);
            }
        }

        $dashboard = match ($user->role) {
            'admin' => route('admin.dashboard'),
            'exporter' => route('exporter.dashboard'),
            default => route('buyer.dashboard'),
        };

        return redirect()->intended($dashboard);
    }

    public function createRegisterBuyer(Request $request): View
    {
        $this->storeRedirectTarget($request);

        return view('auth.register');
    }

    public function registerBuyer(RegisterBuyerRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        if (! empty($validated['redirect_to']) && $this->isSafeInternalPath($validated['redirect_to'])) {
            $request->session()->put('palmtrade_redirect_to', $validated['redirect_to']);
        }

        $user = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'buyer',
            'company_name' => $validated['company_name'],
            'country' => $validated['country'],
            'phone' => $validated['phone'],
            'business_address' => $validated['business_address'] ?? null,
            'status' => 'approved',
        ]);

        event(new Registered($user));

        Auth::login($user);
        $request->session()->regenerate();

        ActivityLogger::log('auth.register_buyer', "New buyer registered: {$user->company_name} ({$user->email}).", $user, [], $user->id);

        return redirect()->route('verification.notice')
<<<<<<< HEAD
            ->with('success', 'Akun Buyer berhasil dibuat. Silakan verifikasi email Anda untuk mulai mengirim Inquiry.');
=======
            ->with('success', __('auth.buyer_created_flash'));
>>>>>>> e97a005 (update penampilan)
    }

    public function createRegisterExporter(): View
    {
        return view('auth.register-exporter');
    }

    public function registerExporter(RegisterExporterRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $file = $request->file('legality_document');
        $filePath = $file->store('documents/legality', 'private');

        $user = DB::transaction(function () use ($validated, $filePath, $file): User {
            $user = User::query()->create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'exporter',
                'company_name' => $validated['business_name'],
                'country' => $validated['country'],
                'phone' => $validated['phone'],
                'business_address' => $validated['address'],
                'status' => 'pending',
                'email_verified_at' => now(),
            ]);

            $business = Business::query()->create([
                'user_id' => $user->id,
                'business_name' => $validated['business_name'],
                'address' => $validated['address'],
                'country' => $validated['country'],
                'business_type' => $validated['business_type'],
                'legal_number' => $validated['legal_number'],
                'business_email' => $validated['business_email'] ?? $validated['email'],
                'business_phone' => $validated['business_phone'] ?? $validated['phone'],
                'website' => $validated['website'] ?? null,
                'description' => $validated['description'] ?? null,
                'verification_status' => 'pending',
            ]);

            Document::query()->create([
                'business_id' => $business->id,
                'uploaded_by' => $user->id,
                'title' => $validated['document_title'],
                'document_type' => $validated['document_type'],
                'file_path' => $filePath,
                'file_size' => $file->getSize(),
                'is_public' => false,
                'verification_status' => 'pending',
            ]);

            ActivityLogger::log('auth.register_exporter', "New exporter registered (pending verification): {$business->business_name}.", $business, [], $user->id);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('exporter.dashboard')
<<<<<<< HEAD
            ->with('success', 'Pendaftaran Eksportir berhasil! Dokumen legalitas Anda sedang menunggu verifikasi Admin.');
=======
            ->with('success', __('auth.exporter_created_flash'));
>>>>>>> e97a005 (update penampilan)
    }

    public function verificationNotice(Request $request): View|RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('buyer.dashboard');
        }

        $localVerifyUrl = app()->isLocal()
            ? URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
                'id' => $request->user()->getKey(),
                'hash' => sha1($request->user()->getEmailForVerification()),
            ])
            : null;

        return view('auth.verify-email', [
            'localVerifyUrl' => $localVerifyUrl,
        ]);
    }

    public function verifyEmail(EmailVerificationRequest $request): RedirectResponse
    {
        $request->fulfill();

        $user = $request->user();
        ActivityLogger::log('auth.email_verified', "Buyer {$user->email} verified email address.", $user, [], $user->id);

        $redirectTarget = $request->session()->pull('palmtrade_redirect_to');
        if ($redirectTarget && $this->isSafeInternalPath($redirectTarget)) {
<<<<<<< HEAD
            return redirect($redirectTarget)->with('success', 'Email berhasil diverifikasi! Anda sekarang dapat mengajukan RFQ.');
        }

        return redirect()->route('buyer.dashboard')->with('success', 'Email berhasil diverifikasi.');
=======
            return redirect($redirectTarget)->with('success', __('auth.email_verified_rfq_flash'));
        }

        return redirect()->route('buyer.dashboard')->with('success', __('auth.email_verified_flash'));
>>>>>>> e97a005 (update penampilan)
    }

    public function resendVerification(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('buyer.dashboard');
        }

        $request->user()->sendEmailVerificationNotification();

<<<<<<< HEAD
        return back()->with('success', 'Tautan verifikasi email baru telah dikirim.');
=======
        return back()->with('success', __('auth.verification_resent'));
>>>>>>> e97a005 (update penampilan)
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    private function storeRedirectTarget(Request $request): void
    {
        $redirectTo = $request->query('redirect_to');
        if (is_string($redirectTo) && $this->isSafeInternalPath($redirectTo)) {
            $request->session()->put('palmtrade_redirect_to', $redirectTo);
        }
    }

    private function isSafeInternalPath(string $path): bool
    {
        return str_starts_with($path, '/') && ! str_starts_with($path, '//');
    }
}
