<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Shriraj Dairy Management System')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">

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

    @php
        $authUser = auth()->user();
        $navItems = [
            ['route' => 'dashboard', 'pattern' => 'dashboard', 'label' => 'Dashboard', 'show' => true],
            ['route' => 'organizations.index', 'pattern' => 'organizations.*', 'label' => 'Organization', 'show' => $authUser->hasPermission('organizations', 'view')],
            ['route' => 'centres.index', 'pattern' => 'centres.*', 'label' => 'Centres', 'show' => $authUser->hasPermission('centres', 'view')],
            ['route' => 'users.index', 'pattern' => 'users.*', 'label' => 'Users', 'show' => $authUser->hasPermission('users', 'view') && $authUser->hasCentreFeature('users')],
            ['route' => 'roles.index', 'pattern' => 'roles.*', 'label' => 'Roles', 'show' => $authUser->hasPermission('roles', 'view') && $authUser->hasCentreFeature('roles')],
            ['route' => 'permissions.index', 'pattern' => 'permissions.*', 'label' => 'Permissions', 'show' => $authUser->hasPermission('permissions', 'view')],
            ['route' => 'centre-features.index', 'pattern' => 'centre-features.*', 'label' => 'Features', 'show' => $authUser->hasPermission('centre_features', 'view')],
            ['route' => 'audit-logs.index', 'pattern' => 'audit-logs.*', 'label' => 'Audit Logs', 'show' => $authUser->hasPermission('audit_logs', 'view') && $authUser->hasCentreFeature('audit_logs')],
        ];

        $switchableCentres = $authUser->isMainDairyAdmin()
            ? \App\Models\Centre::where('status', 'active')->orderBy('name')->get()
            : $authUser->centres()->wherePivot('is_active', true)->where('centres.status', 'active')->orderBy('centres.name')->get();
    @endphp

    <!-- Top Navigation Bar (Laptop & Mobile Header) -->
    <header class="sticky top-0 z-30 bg-white border-b border-orange-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <!-- Mobile Hamburger (opens LEFT sidebar) -->
                    <button type="button" id="mobile-menu-btn" aria-label="Open menu"
                        class="lg:hidden inline-flex items-center justify-center rounded-lg p-2 text-slate-600 hover:bg-orange-50 hover:text-[#F97316] focus:outline-none">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 shrink-0">
                        <div class="h-9 w-9 rounded-xl bg-[#F97316] text-white flex items-center justify-center font-bold text-sm shadow-sm">
                            SD
                        </div>
                        <span class="font-bold text-slate-900 text-base tracking-tight hidden sm:inline">
                            Shriraj Dairy
                        </span>
                    </a>

                    <!-- Laptop Horizontal Navigation -->
                    <nav class="hidden lg:flex items-center gap-1 ml-4">
                        @foreach ($navItems as $item)
                            @if ($item['show'])
                                <a href="{{ route($item['route']) }}"
                                   class="px-3 py-2 rounded-lg text-sm font-medium whitespace-nowrap {{ request()->routeIs($item['pattern']) ? 'bg-orange-50 text-[#F97316]' : 'text-slate-600 hover:text-[#F97316] hover:bg-orange-50/60' }}">
                                    {{ $item['label'] }}
                                </a>
                            @endif
                        @endforeach
                    </nav>
                </div>

                <div class="flex items-center gap-3">
                    @if ($switchableCentres->isNotEmpty())
                        <form method="POST" action="{{ route('centres.switch') }}" class="hidden sm:block">
                            @csrf
                            <select name="centre_id" onchange="this.form.submit()"
                                class="rounded-lg border border-orange-200 bg-orange-50/50 px-2.5 py-1.5 text-xs font-medium text-slate-700 focus:border-[#F97316] focus:outline-none">
                                <option value="" disabled {{ !session('active_centre_id') ? 'selected' : '' }}>Select Centre</option>
                                @foreach ($switchableCentres as $c)
                                    <option value="{{ $c->id }}" {{ (int) session('active_centre_id') === $c->id ? 'selected' : '' }}>
                                        {{ $c->name }} ({{ $c->centre_code }})
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    @endif

                    <div class="hidden sm:flex flex-col text-right">
                        <span class="text-sm font-semibold text-slate-800">{{ $authUser->name }}</span>
                        <span class="text-[11px] text-[#F97316] font-medium uppercase tracking-wide">
                            {{ str_replace('_', ' ', $authUser->user_type) }}
                        </span>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" data-prevent-double-submit>
                        @csrf
                        <button type="submit"
                            class="inline-flex items-center gap-1.5 rounded-lg border border-orange-200 bg-white px-3 py-1.5 text-sm font-medium text-slate-700 hover:bg-orange-50 hover:text-[#F97316] transition">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- Mobile LEFT Sidebar Drawer -->
    <div id="mobile-sidebar-backdrop" class="fixed inset-0 z-40 bg-slate-900/40 hidden lg:hidden"></div>
    <aside id="mobile-sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-white shadow-xl transform -translate-x-full transition-transform duration-200 ease-in-out lg:hidden flex flex-col">
        <div class="flex items-center justify-between px-4 h-16 border-b border-orange-100">
            <div class="flex items-center gap-2">
                <div class="h-8 w-8 rounded-lg bg-[#F97316] text-white flex items-center justify-center font-bold text-xs">SD</div>
                <span class="font-bold text-slate-900">Shriraj Dairy</span>
            </div>
            <button type="button" id="mobile-sidebar-close" aria-label="Close menu" class="p-1.5 rounded-lg text-slate-500 hover:bg-orange-50 hover:text-[#F97316] text-xl leading-none">
                &times;
            </button>
        </div>
        <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
            @foreach ($navItems as $item)
                @if ($item['show'])
                    <a href="{{ route($item['route']) }}"
                       class="block px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs($item['pattern']) ? 'bg-orange-50 text-[#F97316]' : 'text-slate-600 hover:bg-orange-50/60 hover:text-[#F97316]' }}">
                        {{ $item['label'] }}
                    </a>
                @endif
            @endforeach
        </nav>
        <div class="p-4 border-t border-orange-100 text-xs text-slate-500">
            Signed in as <strong class="text-slate-700">{{ $authUser->name }}</strong>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    <script>
        const menuBtn = document.getElementById('mobile-menu-btn');
        const closeBtn = document.getElementById('mobile-sidebar-close');
        const sidebar = document.getElementById('mobile-sidebar');
        const backdrop = document.getElementById('mobile-sidebar-backdrop');

        function openSidebar() {
            sidebar?.classList.remove('-translate-x-full');
            backdrop?.classList.remove('hidden');
        }
        function closeSidebar() {
            sidebar?.classList.add('-translate-x-full');
            backdrop?.classList.add('hidden');
        }

        menuBtn?.addEventListener('click', openSidebar);
        closeBtn?.addEventListener('click', closeSidebar);
        backdrop?.addEventListener('click', closeSidebar);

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
