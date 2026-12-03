@extends('layouts.dashboard', ['title' => __('nav.bank_accounts'), 'breadcrumb' => __('common.role_admin').' / '.__('nav.bank_accounts')])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('nav.bank_accounts') }}</h1>
            <p class="page-subtitle">{{ __('buyer.official_banks') }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[1fr_1.6fr] gap-5">
        <div class="card h-fit">
            <div class="card-header"><h2 class="card-title">{{ __('common.create') }}</h2></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.bank-accounts.store') }}">
                    @csrf
                    <div class="form-group"><label class="form-label">{{ __('payment.sender_bank') }} *</label><input class="form-input" name="bank_name" required placeholder="Bank Mandiri (Persero) Tbk"></div>
                    <div class="form-group"><label class="form-label">{{ __('admin.account_number') }} *</label><input class="form-input font-mono-num" name="account_number" required placeholder="123-00-9988776-5"></div>
                    <div class="form-group"><label class="form-label">{{ __('payment.sender_name') }} *</label><input class="form-input" name="account_holder" required placeholder="PT PalmTrade Escrow Indonesia"></div>
                    <div class="grid-2">
                        <div class="form-group"><label class="form-label">SWIFT</label><input class="form-input font-mono-num" name="swift_code" placeholder="BMRIIDJA"></div>
                        <div class="form-group"><label class="form-label">Currency *</label><input class="form-input font-mono-num" name="currency" value="USD" maxlength="3" required></div>
                    </div>
                    <div class="form-group"><label class="form-label">{{ __('admin.branch') }}</label><input class="form-input" name="branch" placeholder="Jakarta Sudirman"></div>
                    <div class="form-group"><label class="form-label">{{ __('common.notes') }}</label><textarea class="form-textarea" name="instructions"></textarea></div>
                    <div class="form-group"><label class="flex gap-2 items-center text-[13px] font-semibold cursor-pointer"><input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 accent-primary-700"> {{ pt_status('active') }}</label></div>
                    <button type="submit" class="btn btn-primary w-full">{{ __('common.save') }}</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h2 class="card-title">{{ __('nav.bank_accounts') }}</h2></div>
            <div class="card-body space-y-3">
                @forelse($bankAccounts as $bank)
                    <div class="border border-border rounded-[8px] p-4">
                        <form method="POST" action="{{ route('admin.bank-accounts.update', $bank) }}">
                            @csrf
                            @method('PUT')
                            <div class="grid-3 gap-2.5 mb-3">
                                <div>
                                    <label class="form-label">Bank</label>
                                    <input class="form-input" name="bank_name" value="{{ $bank->bank_name }}" required>
                                </div>
                                <div>
                                    <label class="form-label">{{ __('admin.account_number') }}</label>
                                    <input class="form-input font-mono-num" name="account_number" value="{{ $bank->account_number }}" required>
                                </div>
                                <div>
                                    <label class="form-label">{{ __('payment.sender_name') }}</label>
                                    <input class="form-input" name="account_holder" value="{{ $bank->account_holder }}" required>
                                </div>
                            </div>
                            <div class="grid-3 gap-2.5 mb-3">
                                <div>
                                    <label class="form-label">SWIFT</label>
                                    <input class="form-input font-mono-num" name="swift_code" value="{{ $bank->swift_code }}">
                                </div>
                                <div>
                                    <label class="form-label">{{ __('admin.branch') }}</label>
                                    <input class="form-input" name="branch" value="{{ $bank->branch }}">
                                </div>
                                <div>
                                    <label class="form-label">Currency</label>
                                    <input class="form-input font-mono-num" name="currency" value="{{ $bank->currency }}" maxlength="3" required>
                                </div>
                            </div>
                            <div class="flex justify-between items-center gap-3 flex-wrap">
                                <label class="flex gap-2 items-center text-[13px] font-semibold text-ink cursor-pointer">
                                    <input type="checkbox" name="is_active" value="1" @checked($bank->is_active) class="w-4 h-4 accent-primary-700">
                                    <span>{{ pt_status('active') }}</span>
                                    <x-status-badge :status="$bank->is_active ? 'approved' : 'inactive'" />
                                </label>
                                <button type="submit" class="btn btn-secondary btn-sm">{{ __('common.save') }}</button>
                            </div>
                        </form>
                        <form method="POST" action="{{ route('admin.bank-accounts.destroy', $bank) }}" class="mt-2.5" onsubmit="return confirm('{{ __('common.confirm_delete') }}')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">{{ __('common.delete') }}</button>
                        </form>
                    </div>
                @empty
                    <p class="text-muted">{{ __('common.no_records') }}</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
