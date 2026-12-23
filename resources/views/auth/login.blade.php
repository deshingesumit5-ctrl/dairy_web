@extends('layouts.guest')

@section('title', 'Login - Shriraj Dairy Management System')

@section('content')
<div class="mb-6">
    <h2 class="text-xl font-semibold text-slate-900">Sign in to your account</h2>
    <p class="mt-1 text-sm text-slate-500">Enter your email or username and password.</p>
</div>

<form method="POST" action="{{ route('login.submit') }}" class="space-y-5" data-prevent-double-submit novalidate id="login-form" autocomplete="off">
    @csrf

    <div>
        <label for="login" class="block text-sm font-medium text-slate-700">
            Email or Username <span class="text-red-500">*</span>
        </label>
        <input id="login" name="login" type="text" value="{{ old('login') }}" required autofocus
            autocomplete="off" readonly onfocus="this.removeAttribute('readonly');"
            placeholder="Enter email or username"
            class="mt-1.5 block w-full rounded-xl border {{ $errors->has('login') ? 'border-red-400' : 'border-slate-300' }} bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
        @error('login')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
        <p id="login-client-error" class="mt-1.5 text-xs text-red-600 hidden"></p>
    </div>

    <div>
        <label for="password" class="block text-sm font-medium text-slate-700">
            Password <span class="text-red-500">*</span>
        </label>
        <div class="relative mt-1.5">
            <input id="password" name="password" type="password" required
                autocomplete="new-password" readonly onfocus="this.removeAttribute('readonly');"
                placeholder="Enter your password"
                class="block w-full rounded-xl border {{ $errors->has('password') ? 'border-red-400' : 'border-slate-300' }} bg-white px-3.5 py-2.5 pr-11 text-sm text-slate-900 placeholder-slate-400 shadow-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
            <button type="button" id="toggle-password" aria-label="Toggle password visibility"
                class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-500 hover:text-[#F97316] focus:outline-none">
                <svg id="eye-icon" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <svg id="eye-off-icon" class="h-5 w-5 hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                </svg>
            </button>
        </div>
        <div class="mt-1.5 flex justify-end">
            <a href="{{ route('password.forgot') }}" class="text-xs font-medium text-[#F97316] hover:text-orange-600">
                Forgot password?
            </a>
        </div>
        @error('password')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
        <p id="password-client-error" class="mt-1.5 text-xs text-red-600 hidden"></p>
    </div>

    <div class="flex items-center">
        <input id="remember" name="remember" type="checkbox"
            class="h-4 w-4 rounded border-slate-300 text-[#F97316] focus:ring-[#F97316]">
        <label for="remember" class="ml-2 block text-sm text-slate-600">
            Keep me signed in
        </label>
    </div>

    <button type="submit"
        class="w-full flex justify-center items-center rounded-xl bg-[#F97316] px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-orange-500/25 hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-[#F97316] focus:ring-offset-2 transition">
        Sign In
    </button>
</form>
@endsection

@push('scripts')
<script>
    const pwdInput = document.getElementById('password');
    const toggleBtn = document.getElementById('toggle-password');
    const eyeIcon = document.getElementById('eye-icon');
    const eyeOffIcon = document.getElementById('eye-off-icon');
    toggleBtn?.addEventListener('click', function () {
        const isPwd = pwdInput.type === 'password';
        pwdInput.type = isPwd ? 'text' : 'password';
        eyeIcon?.classList.toggle('hidden', isPwd);
        eyeOffIcon?.classList.toggle('hidden', !isPwd);
    });

    document.getElementById('login-form')?.addEventListener('submit', function (e) {
        let valid = true;
        const loginEl = document.getElementById('login');
        const loginErr = document.getElementById('login-client-error');
        const pwdErr = document.getElementById('password-client-error');

        loginErr.classList.add('hidden');
        pwdErr.classList.add('hidden');

        if (!loginEl.value.trim()) {
            loginErr.textContent = 'Please enter your email or username.';
            loginErr.classList.remove('hidden');
            valid = false;
        }
        if (!pwdInput.value) {
            pwdErr.textContent = 'Please enter your password.';
            pwdErr.classList.remove('hidden');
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
