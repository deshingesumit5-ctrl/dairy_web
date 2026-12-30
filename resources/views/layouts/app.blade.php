<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Shriraj Dairy Management System')</title>
    <link rel="icon" href="data:,">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[var(--color-bg)] text-slate-800 antialiased text-[14px]">

    @if (session('success'))
        <div id="toast-success" class="fixed top-4 right-4 z-50 flex items-center gap-3 bg-white border-l-4 border-[var(--color-primary)] shadow-lg rounded-xl px-4 py-3 text-sm text-slate-700 max-w-sm">
            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-teal-50 text-[var(--color-primary)] font-bold">✓</span>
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
        $mainItems = [
            [
                'route' => 'dashboard',
                'pattern' => 'dashboard',
                'label' => 'Dashboard',
                'show' => true,
                'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
            ],
            [
                'route' => 'collections.index',
                'pattern' => 'collections.*',
                'label' => 'Collections',
                'show' => true,
                'icon' => 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10',
            ],
            [
                'route' => 'farmers.index',
                'pattern' => 'farmers.*',
                'label' => 'Farmers',
                'show' => true,
                'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
            ],
            [
                'route' => 'centre-features.index',
                'pattern' => 'centre-features.*',
                'label' => 'Features',
                'show' => $authUser->hasPermission('centre_features', 'view'),
                'icon' => 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z',
            ],
            [
                'route' => 'audit-logs.index',
                'pattern' => 'audit-logs.*',
                'label' => 'Audit Logs',
                'show' => $authUser->hasPermission('audit_logs', 'view') && $authUser->hasCentreFeature('audit_logs'),
                'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
            ],
        ];

        $canViewCentres = $authUser->hasPermission('centres', 'view');
        $canViewOrgs = $authUser->hasPermission('organizations', 'view');
        $showSettings = $canViewCentres || $canViewOrgs;
        $settingsActive = request()->routeIs('centres.*') || request()->routeIs('organizations.*');

        $switchableCentres = $authUser->isMainDairyAdmin()
            ? \App\Models\Centre::where('status', 'active')->orderBy('name')->get()
            : $authUser->centres()->wherePivot('is_active', true)->where('centres.status', 'active')->orderBy('centres.name')->get();

        $activeCentre = $switchableCentres->firstWhere('id', (int) session('active_centre_id'));
    @endphp

    <div class="min-h-screen flex bg-[var(--color-bg)]">
        <!-- Mobile Sidebar Backdrop -->
        <div id="sidebar-backdrop" class="fixed inset-0 z-40 bg-slate-900/40 hidden lg:hidden"></div>

        <!-- Left Sidebar -->
        <aside id="app-sidebar"
            class="fixed inset-y-0 left-0 z-50 w-60 bg-white border-r border-[var(--color-border)] flex flex-col transform -translate-x-full lg:translate-x-0 lg:static lg:inset-auto transition-all duration-200 ease-in-out shrink-0">
            <!-- Brand Header -->
            <div class="h-14 px-4 flex items-center justify-between border-b border-[var(--color-border)]">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 overflow-hidden">
                    <div class="h-8 w-8 rounded-lg bg-[var(--color-primary)] text-white flex items-center justify-center font-bold text-xs shrink-0 shadow-sm">
                        SD
                    </div>
                    <span class="sidebar-label font-bold text-[var(--color-heading)] text-base tracking-tight whitespace-nowrap">
                        Shriraj Dairy
                    </span>
                </a>
                <button type="button" id="mobile-sidebar-close" aria-label="Close menu"
                    class="lg:hidden p-1 rounded-lg text-slate-500 hover:bg-slate-100 text-xl leading-none">
                    &times;
                </button>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 py-4 pr-3 pl-2 space-y-1 overflow-y-auto">
                @foreach ($mainItems as $item)
                    @if ($item['show'])
                        @php $isActive = request()->routeIs($item['pattern']); @endphp
                        <a href="{{ route($item['route']) }}"
                           class="flex items-center gap-3 px-3 py-2.5 text-sm font-medium transition rounded-r-full {{ $isActive ? 'bg-[var(--color-primary)] text-white shadow-sm' : 'text-slate-600 hover:bg-teal-50/70 hover:text-[var(--color-primary)]' }}">
                            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}" />
                            </svg>
                            <span class="sidebar-label whitespace-nowrap">{{ $item['label'] }}</span>
                        </a>
                    @endif
                @endforeach

                @if ($showSettings)
                    <div class="pt-1">
                        <button type="button" id="settings-menu-toggle"
                            class="w-full flex items-center justify-between gap-3 px-3 py-2.5 text-sm font-medium rounded-r-full transition {{ $settingsActive ? 'text-[var(--color-primary)] bg-teal-50/70' : 'text-slate-600 hover:bg-teal-50/70 hover:text-[var(--color-primary)]' }}">
                            <span class="flex items-center gap-3">
                                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span class="sidebar-label whitespace-nowrap">Settings</span>
                            </span>
                            <svg id="settings-chevron" class="h-4 w-4 shrink-0 transition-transform {{ $settingsActive ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div id="settings-submenu" class="mt-1 space-y-1 {{ $settingsActive ? '' : 'hidden' }}">
                            @if ($canViewCentres)
                                <a href="{{ route('centres.index') }}"
                                   class="flex items-center gap-2 pl-9 pr-3 py-2 text-sm font-medium rounded-r-full transition {{ request()->routeIs('centres.*') ? 'bg-[var(--color-primary)] text-white shadow-sm' : 'text-slate-600 hover:bg-teal-50/70 hover:text-[var(--color-primary)]' }}">
                                    <span class="h-1.5 w-1.5 rounded-full bg-current shrink-0"></span>
                                    <span class="sidebar-label whitespace-nowrap">Centre Master</span>
                                </a>
                            @endif
                            @if ($canViewOrgs)
                                <a href="{{ route('organizations.index') }}"
                                   class="flex items-center gap-2 pl-9 pr-3 py-2 text-sm font-medium rounded-r-full transition {{ request()->routeIs('organizations.*') ? 'bg-[var(--color-primary)] text-white shadow-sm' : 'text-slate-600 hover:bg-teal-50/70 hover:text-[var(--color-primary)]' }}">
                                    <span class="h-1.5 w-1.5 rounded-full bg-current shrink-0"></span>
                                    <span class="sidebar-label whitespace-nowrap">Organisation</span>
                                </a>
                            @endif
                        </div>
                    </div>
                @endif
            </nav>

            <!-- Sidebar Footer -->
            <div class="p-3 border-t border-[var(--color-border)] text-xs text-slate-500 sidebar-label">
                Shriraj Dairy &copy; {{ date('Y') }}
            </div>
        </aside>

        <!-- Main Area -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Top Bar -->
            <header class="sticky top-0 z-30 h-14 bg-white border-b border-[var(--color-border)] px-4 sm:px-6 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <!-- Hamburger (toggles sidebar on desktop & mobile) -->
                    <button type="button" id="sidebar-toggle-btn" aria-label="Toggle sidebar"
                        class="inline-flex items-center justify-center rounded-lg p-2 text-slate-600 hover:bg-teal-50 hover:text-[var(--color-primary)] focus:outline-none">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    @if ($switchableCentres->isNotEmpty())
                        <form method="POST" action="{{ route('centres.switch') }}" class="min-w-0">
                            @csrf
                            <select name="centre_id" onchange="this.form.submit()"
                                class="max-w-xs sm:max-w-md truncate rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-xs font-semibold text-[var(--color-heading)] focus:border-[var(--color-primary)] focus:outline-none">
                                <option value="" disabled {{ !session('active_centre_id') ? 'selected' : '' }}>Select Centre</option>
                                @foreach ($switchableCentres as $c)
                                    <option value="{{ $c->id }}" {{ (int) session('active_centre_id') === $c->id ? 'selected' : '' }}>
                                        [{{ $c->centre_code }}] {{ $c->name }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    @elseif ($activeCentre)
                        <span class="text-xs font-semibold text-[var(--color-heading)] truncate">
                            [{{ $activeCentre->centre_code }}] {{ $activeCentre->name }}
                        </span>
                    @endif
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <!-- User Avatar Menu -->
                    <div class="relative" id="profile-menu-wrapper">
                        <button type="button" id="profile-menu-btn" aria-label="Profile menu"
                            class="inline-flex h-9 w-9 items-center justify-center rounded-md bg-slate-100 border border-slate-200 text-[var(--color-heading)] font-semibold text-sm hover:bg-[var(--color-primary)] hover:text-white focus:outline-none transition">
                            {{ strtoupper(substr($authUser->name, 0, 1)) }}
                        </button>

                        <div id="profile-dropdown" class="hidden absolute right-0 mt-2 w-60 rounded-xl bg-white border border-[var(--color-border)] shadow-lg py-2 z-50">
                            <div class="px-4 py-2.5 border-b border-[var(--color-border)]">
                                <p class="text-sm font-semibold text-slate-900">{{ $authUser->name }}</p>
                                <p class="text-[11px] font-medium text-[var(--color-primary)] uppercase tracking-wide mt-0.5">
                                    {{ str_replace('_', ' ', $authUser->user_type) }}
                                </p>
                            </div>
                            <form method="POST" action="{{ route('logout') }}" data-prevent-double-submit class="p-1.5">
                                @csrf
                                <button type="submit"
                                    class="w-full flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50 transition text-left">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 p-4 sm:p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        const sidebar = document.getElementById('app-sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        const toggleBtn = document.getElementById('sidebar-toggle-btn');
        const closeBtn = document.getElementById('mobile-sidebar-close');
        const settingsToggle = document.getElementById('settings-menu-toggle');
        const settingsSubmenu = document.getElementById('settings-submenu');
        const settingsChevron = document.getElementById('settings-chevron');

        function isDesktop() {
            return window.innerWidth >= 1024;
        }

        toggleBtn?.addEventListener('click', function () {
            if (isDesktop()) {
                sidebar.classList.toggle('lg:hidden');
            } else {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            }
        });

        function closeMobileSidebar() {
            sidebar?.classList.add('-translate-x-full');
            backdrop?.classList.add('hidden');
        }

        closeBtn?.addEventListener('click', closeMobileSidebar);
        backdrop?.addEventListener('click', closeMobileSidebar);

        settingsToggle?.addEventListener('click', function () {
            settingsSubmenu?.classList.toggle('hidden');
            settingsChevron?.classList.toggle('rotate-180');
        });

        const profileBtn = document.getElementById('profile-menu-btn');
        const profileDropdown = document.getElementById('profile-dropdown');
        profileBtn?.addEventListener('click', function (e) {
            e.stopPropagation();
            profileDropdown?.classList.toggle('hidden');
        });
        document.addEventListener('click', function () {
            profileDropdown?.classList.add('hidden');
        });

        document.querySelectorAll('form[data-prevent-double-submit]').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                if (form.dataset.submitted === 'true') {
                    e.preventDefault();
                    return;
                }
                form.dataset.submitted = 'true';
            });
        });

        setTimeout(function () {
            document.getElementById('toast-success')?.remove();
            document.getElementById('toast-error')?.remove();
        }, 4000);
    </script>
</body>
</html>
