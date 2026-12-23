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

                    <!-- Notification Bell Icon -->
                    <div class="relative" id="notification-menu-wrapper">
                        <button type="button" id="notification-menu-btn" aria-label="Notifications"
                            class="relative inline-flex h-9 w-9 items-center justify-center rounded-full border border-orange-100 bg-orange-50/40 text-slate-600 hover:bg-orange-50 hover:text-[#F97316] focus:outline-none transition">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                        </button>
                        <div id="notification-dropdown" class="hidden absolute right-0 mt-2 w-64 rounded-xl bg-white border border-orange-100 shadow-lg py-3 px-4 z-50">
                            <p class="text-xs font-semibold text-slate-800 mb-1">Notifications</p>
                            <p class="text-xs text-slate-500">No new notifications.</p>
                        </div>
                    </div>

                    <!-- Profile Icon & Dropdown -->
                    <div class="relative" id="profile-menu-wrapper">
                        <button type="button" id="profile-menu-btn" aria-label="Profile menu"
                            class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-orange-50 border border-orange-200 text-[#F97316] hover:bg-[#F97316] hover:text-white focus:outline-none transition">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </button>

                        <div id="profile-dropdown" class="hidden absolute right-0 mt-2 w-64 rounded-xl bg-white border border-orange-100 shadow-lg py-2.5 z-50">
                            <div class="px-5 py-3 border-b border-orange-100">
                                <p class="text-sm font-semibold text-slate-900">{{ $authUser->name }}</p>
                                <p class="text-[11px] font-medium text-[#F97316] uppercase tracking-wide mt-0.5">
                                    {{ str_replace('_', ' ', $authUser->user_type) }}
                                </p>
                            </div>
                            <form method="POST" action="{{ route('logout') }}" data-prevent-double-submit class="p-1.5">
                                @csrf
                                <button type="submit"
                                    class="w-full flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-red-600 hover:bg-orange-50 transition text-left">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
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

        // Navbar dropdowns (Profile & Notifications)
        const profileBtn = document.getElementById('profile-menu-btn');
        const profileDropdown = document.getElementById('profile-dropdown');
        const notifBtn = document.getElementById('notification-menu-btn');
        const notifDropdown = document.getElementById('notification-dropdown');

        profileBtn?.addEventListener('click', function (e) {
            e.stopPropagation();
            notifDropdown?.classList.add('hidden');
            profileDropdown?.classList.toggle('hidden');
        });

        notifBtn?.addEventListener('click', function (e) {
            e.stopPropagation();
            profileDropdown?.classList.add('hidden');
            notifDropdown?.classList.toggle('hidden');
        });

        document.addEventListener('click', function (e) {
            if (!document.getElementById('profile-menu-wrapper')?.contains(e.target)) {
                profileDropdown?.classList.add('hidden');
            }
            if (!document.getElementById('notification-menu-wrapper')?.contains(e.target)) {
                notifDropdown?.classList.add('hidden');
            }
            document.querySelectorAll('.orange-select-menu').forEach(function (menu) {
                if (!menu.parentElement.contains(e.target)) {
                    menu.classList.add('hidden');
                }
            });
        });

        window.initOrangeSelects = function (root = document) {
            root.querySelectorAll('select:not([data-orange-enhanced])').forEach(function (select) {
                select.dataset.orangeEnhanced = 'true';
                select.classList.add('hidden');

                const wrapper = document.createElement('div');
                wrapper.className = 'relative orange-select-wrapper w-full';
                select.parentNode.insertBefore(wrapper, select);
                wrapper.appendChild(select);

                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = select.className.replace('hidden', '') + ' flex items-center justify-between text-left bg-white cursor-pointer';
                if (!btn.className.includes('w-full')) btn.className += ' w-full';

                const labelSpan = document.createElement('span');
                labelSpan.className = 'truncate';
                const arrow = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                arrow.setAttribute('class', 'h-4 w-4 shrink-0 ml-2 text-slate-500');
                arrow.setAttribute('fill', 'none');
                arrow.setAttribute('stroke', 'currentColor');
                arrow.setAttribute('stroke-width', '2');
                arrow.setAttribute('viewBox', '0 0 24 24');
                arrow.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />';
                btn.appendChild(labelSpan);
                btn.appendChild(arrow);

                const menu = document.createElement('div');
                menu.className = 'orange-select-menu hidden absolute left-0 right-0 mt-1 max-h-60 overflow-y-auto rounded-xl bg-white border border-orange-200 shadow-lg py-1 z-50';

                function syncFromSelect() {
                    const selectedOpt = select.options[select.selectedIndex];
                    labelSpan.textContent = selectedOpt ? selectedOpt.text : '';
                    menu.innerHTML = '';
                    Array.from(select.options).forEach(function (opt) {
                        const item = document.createElement('button');
                        item.type = 'button';
                        item.textContent = opt.text;
                        const isSelected = opt.value === select.value;
                        item.className = 'w-full text-left px-3.5 py-2 text-sm transition ' +
                            (opt.disabled ? 'text-slate-400 cursor-not-allowed ' : 'cursor-pointer ') +
                            (isSelected ? 'bg-[#F97316] text-white font-medium' : 'text-slate-700 hover:bg-orange-50 hover:text-[#F97316]');
                        if (!opt.disabled) {
                            item.addEventListener('click', function () {
                                select.value = opt.value;
                                select.dispatchEvent(new Event('change', { bubbles: true }));
                                syncFromSelect();
                                menu.classList.add('hidden');
                            });
                        }
                        menu.appendChild(item);
                    });
                }

                btn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    document.querySelectorAll('.orange-select-menu').forEach(function (m) {
                        if (m !== menu) m.classList.add('hidden');
                    });
                    menu.classList.toggle('hidden');
                });

                select.addEventListener('change', syncFromSelect);
                wrapper.appendChild(btn);
                wrapper.appendChild(menu);
                syncFromSelect();
                select._syncOrangeSelect = syncFromSelect;
            });
        };

        document.addEventListener('DOMContentLoaded', function () {
            window.initOrangeSelects();
        });
    </script>
    @stack('scripts')
</body>
</html>
