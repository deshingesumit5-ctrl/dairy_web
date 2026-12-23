@extends('layouts.guest')

@section('title', 'Login - Shriraj Dairy Management System')

@section('content')
<div class="mb-6">
    <h2 class="text-xl font-semibold text-slate-900">Sign in to your account</h2>
    <p class="mt-1 text-sm text-slate-500">Enter your email or username and password.</p>
</div>

<form method="POST" action="{{ route('login.submit') }}" class="space-y-5" data-prevent-double-submit novalidate id="login-form">
    @csrf

    <div>
        <label for="login" class="block text-sm font-medium text-slate-700">
            Email or Username <span class="text-red-500">*</span>
        </label>
        <input id="login" name="login" type="text" value="{{ old('login') }}" required autofocus
            placeholder="admin@gmail.com or admin"
            class="mt-1.5 block w-full rounded-xl border {{ $errors->has('login') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
        @error('login')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
        <p id="login-client-error" class="mt-1.5 text-xs text-red-600 hidden"></p>
    </div>

    <div>
        <div class="flex items-center justify-between">
            <label for="password" class="block text-sm font-medium text-slate-700">
                Password <span class="text-red-500">*</span>
            </label>
            <a href="{{ route('password.forgot') }}" class="text-xs font-medium text-[#F97316] hover:text-orange-600">
                Forgot password?
            </a>
        </div>
        <div class="relative mt-1.5">
            <input id="password" name="password" type="password" required
                placeholder="Enter your password"
                class="block w-full rounded-xl border {{ $errors->has('password') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 pr-16 text-sm text-slate-900 placeholder-slate-400 shadow-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
            <button type="button" id="toggle-password"
                class="absolute inset-y-0 right-0 px-3 text-xs font-medium text-slate-500 hover:text-[#F97316] focus:outline-none">
                Show
            </button>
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
    toggleBtn?.addEventListener('click', function () {
        const isPwd = pwdInput.type === 'password';
        pwdInput.type = isPwd ? 'text' : 'password';
        toggleBtn.textContent = isPwd ? 'Hide' : 'Show';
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
