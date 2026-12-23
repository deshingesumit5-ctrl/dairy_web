<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Shriraj Dairy Management System')</title>
    <link rel="icon" href="data:,">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-orange-50 via-white to-orange-100/60 text-slate-800 antialiased flex flex-col justify-center py-8 px-4 sm:px-6 lg:px-8">

    @if (session('success'))
        <div id="toast-success" class="fixed top-4 right-4 z-50 flex items-center gap-3 bg-white border-l-4 border-emerald-500 shadow-lg rounded-xl px-4 py-3 text-sm text-slate-700 max-w-sm">
            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-100 text-emerald-600 font-bold">✓</span>
            <span>{{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="ml-2 text-slate-400 hover:text-slate-600">&times;</button>
        </div>
    @endif

    @if (session('error'))
        <div id="toast-error" class="fixed top-4 right-4 z-50 flex items-center gap-3 bg-white border-l-4 border-red-500 shadow-lg rounded-xl px-4 py-3 text-sm text-slate-700 max-w-sm">
            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-red-100 text-red-600 font-bold">!</span>
            <span>{{ session('error') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="ml-2 text-slate-400 hover:text-slate-600">&times;</button>
        </div>
    @endif

    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <div class="flex flex-col items-center">
        
            <h1 class="mt-4 text-center text-2xl font-bold tracking-tight text-slate-900">
                Shriraj Dairy Management System
            </h1>
        
        </div>
    </div>

    <div class="mt-6 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white py-8 px-6 shadow-xl shadow-orange-900/5 ring-1 ring-orange-100 rounded-2xl sm:px-10">
            @yield('content')
        </div>
    </div>

    <script>
        document.querySelectorAll('form[data-prevent-double-submit]').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                if (form.dataset.submitted === 'true') {
                    e.preventDefault();
                    return;
                }
                if (typeof form.checkValidity === 'function' && !form.checkValidity()) {
                    return;
                }
                form.dataset.submitted = 'true';
                const btn = form.querySelector('button[type="submit"]');
                if (btn) {
                    btn.disabled = true;
                    btn.classList.add('opacity-70', 'cursor-not-allowed');
                }
            });
        });

        setTimeout(function () {
            document.getElementById('toast-success')?.remove();
            document.getElementById('toast-error')?.remove();
        }, 5000);
    </script>
    @stack('scripts')
</body>
</html>
