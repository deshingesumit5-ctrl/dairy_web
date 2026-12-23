@extends('layouts.guest')

@section('title', 'Forgot Password - Shriraj Dairy Management System')

@section('content')
<div class="mb-6">
    <h2 class="text-xl font-semibold text-slate-900">Forgot Password</h2>
    <p class="mt-1 text-sm text-slate-500">Enter your registered email and set a new password.</p>
</div>

<form method="POST" action="{{ route('password.direct-reset') }}" class="space-y-5" data-prevent-double-submit novalidate id="forgot-form">
    @csrf

    <div>
        <label for="email" class="block text-sm font-medium text-slate-700">
            Registered Email <span class="text-red-500">*</span>
        </label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
            placeholder="admin@gmail.com"
            class="mt-1.5 block w-full rounded-xl border {{ $errors->has('email') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
        @error('email')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
        <p id="email-client-error" class="mt-1.5 text-xs text-red-600 hidden"></p>
    </div>

    <div>
        <label for="password" class="block text-sm font-medium text-slate-700">
            New Password <span class="text-red-500">*</span>
        </label>
        <input id="password" name="password" type="password" required
            autocomplete="new-password" readonly onfocus="this.removeAttribute('readonly');"
            placeholder="Enter new password"
            class="mt-1.5 block w-full rounded-xl border {{ $errors->has('password') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
        <p class="mt-1 text-xs text-slate-500">Minimum 8 characters with uppercase, lowercase, number, and special character.</p>
        @error('password')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="password_confirmation" class="block text-sm font-medium text-slate-700">
            Confirm New Password <span class="text-red-500">*</span>
        </label>
        <input id="password_confirmation" name="password_confirmation" type="password" required
            autocomplete="new-password" readonly onfocus="this.removeAttribute('readonly');"
            placeholder="Confirm new password"
            class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
    </div>

    <button type="submit"
        class="w-full flex justify-center items-center rounded-xl bg-[#F97316] px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-orange-500/25 hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-[#F97316] focus:ring-offset-2 transition">
        Save
    </button>

    <div class="text-center">
        <a href="{{ route('login') }}" class="text-sm font-medium text-slate-600 hover:text-[#F97316]">
            &larr; Back to Login
        </a>
    </div>
</form>
@endsection

@push('scripts')
<script>
    document.getElementById('forgot-form')?.addEventListener('submit', function (e) {
        const emailEl = document.getElementById('email');
        const errEl = document.getElementById('email-client-error');
        errEl.classList.add('hidden');

        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailEl.value.trim() || !emailPattern.test(emailEl.value.trim())) {
            e.preventDefault();
            errEl.textContent = 'Please enter a valid registered email address.';
            errEl.classList.remove('hidden');
            this.dataset.submitted = 'false';
            const btn = this.querySelector('button[type="submit"]');
            if (btn) {
                btn.disabled = false;
                btn.classList.remove('opacity-70', 'cursor-not-allowed');
            }
        }
    });
</script>
@endpush
