@extends('layouts.guest')

@section('title', 'Reset Password - Shriraj Dairy Management System')

@section('content')
<div class="mb-6">
    <h2 class="text-xl font-semibold text-slate-900">Verify OTP &amp; Reset Password</h2>
    <p class="mt-1 text-sm text-slate-500">Enter the 6-digit OTP sent to <strong class="text-slate-700">{{ $email }}</strong>.</p>
</div>

<form method="POST" action="{{ route('password.reset.submit') }}" class="space-y-5" data-prevent-double-submit novalidate id="reset-form">
    @csrf
    <input type="hidden" name="email" value="{{ $email }}">

    <div>
        <label for="otp" class="block text-sm font-medium text-slate-700">
            6-Digit OTP <span class="text-red-500">*</span>
        </label>
        <input id="otp" name="otp" type="text" inputmode="numeric" maxlength="6" value="{{ old('otp') }}" required autofocus
            placeholder="123456"
            class="mt-1.5 block w-full rounded-xl border {{ $errors->has('otp') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm tracking-widest text-slate-900 placeholder-slate-400 shadow-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
        @error('otp')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
        <p id="otp-client-error" class="mt-1.5 text-xs text-red-600 hidden"></p>
    </div>

    <div>
        <label for="password" class="block text-sm font-medium text-slate-700">
            New Password <span class="text-red-500">*</span>
        </label>
        <div class="relative mt-1.5">
            <input id="password" name="password" type="password" required
                placeholder="Min 8 chars, upper, lower, number, symbol"
                class="block w-full rounded-xl border {{ $errors->has('password') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 pr-16 text-sm text-slate-900 placeholder-slate-400 shadow-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
            <button type="button" data-toggle="password"
                class="absolute inset-y-0 right-0 px-3 text-xs font-medium text-slate-500 hover:text-[#F97316]">Show</button>
        </div>
        @error('password')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
        <p id="password-client-error" class="mt-1.5 text-xs text-red-600 hidden"></p>
    </div>

    <div>
        <label for="password_confirmation" class="block text-sm font-medium text-slate-700">
            Confirm Password <span class="text-red-500">*</span>
        </label>
        <div class="relative mt-1.5">
            <input id="password_confirmation" name="password_confirmation" type="password" required
                placeholder="Re-enter new password"
                class="block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 pr-16 text-sm text-slate-900 placeholder-slate-400 shadow-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
            <button type="button" data-toggle="password_confirmation"
                class="absolute inset-y-0 right-0 px-3 text-xs font-medium text-slate-500 hover:text-[#F97316]">Show</button>
        </div>
        <p id="confirm-client-error" class="mt-1.5 text-xs text-red-600 hidden"></p>
    </div>

    <button type="submit"
        class="w-full flex justify-center items-center rounded-xl bg-[#F97316] px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-orange-500/25 hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-[#F97316] focus:ring-offset-2 transition">
        Reset Password
    </button>

    <div class="flex items-center justify-between text-xs">
        <a href="{{ route('password.forgot') }}" class="font-medium text-[#F97316] hover:text-orange-600">
            Request new OTP
        </a>
        <a href="{{ route('login') }}" class="font-medium text-slate-600 hover:text-[#F97316]">
            Back to Login
        </a>
    </div>
</form>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('button[data-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const target = document.getElementById(this.dataset.toggle);
            const isPwd = target.type === 'password';
            target.type = isPwd ? 'text' : 'password';
            this.textContent = isPwd ? 'Hide' : 'Show';
        });
    });

    document.getElementById('reset-form')?.addEventListener('submit', function (e) {
        let valid = true;
        const otp = document.getElementById('otp').value.trim();
        const pwd = document.getElementById('password').value;
        const confirm = document.getElementById('password_confirmation').value;

        const otpErr = document.getElementById('otp-client-error');
        const pwdErr = document.getElementById('password-client-error');
        const confErr = document.getElementById('confirm-client-error');

        otpErr.classList.add('hidden');
        pwdErr.classList.add('hidden');
        confErr.classList.add('hidden');

        if (!/^\d{6}$/.test(otp)) {
            otpErr.textContent = 'OTP must be exactly 6 digits.';
            otpErr.classList.remove('hidden');
            valid = false;
        }

        const strongPwd = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&#^()_\-+=]).{8,}$/;
        if (!strongPwd.test(pwd)) {
            pwdErr.textContent = 'Password must be at least 8 characters with uppercase, lowercase, number, and symbol.';
            pwdErr.classList.remove('hidden');
            valid = false;
        }

        if (pwd !== confirm) {
            confErr.textContent = 'Password confirmation does not match.';
            confErr.classList.remove('hidden');
            valid = false;
        }

        if (!valid) {
            e.preventDefault();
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
