@extends('layouts.app')

@section('title', 'User Management - Shriraj Dairy')

@section('content')
@php
    $org = \App\Models\Organization::first();
@endphp

<div class="space-y-4">
    <!-- Top Bar -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2 text-sm">
            <a href="{{ route('organizations.index') }}" class="inline-flex items-center justify-center h-8 w-8 rounded-full hover:bg-slate-200 text-slate-700 transition">
                &larr;
            </a>
            <h1 class="text-base font-bold text-[var(--color-heading)]">
                User Management
                @if ($org)
                    <span class="font-normal">({{ $org->name }})</span>
                @endif
            </h1>
        </div>

        @if (auth()->user()->hasPermission('users', 'add'))
            <a href="{{ route('users.create') }}"
               class="text-sm font-semibold text-[var(--color-heading)] hover:text-[var(--color-primary)] transition">
                + Add User
            </a>
        @endif
    </div>

    <!-- Filters -->
    <div class="flex flex-wrap items-center gap-4">
        <div class="flex items-center gap-2">
            <label for="user-role-filter" class="text-xs font-medium text-slate-600">Role :</label>
            <select id="user-role-filter"
                class="w-48 rounded border border-slate-300 bg-white px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                <option value="">All</option>
                @foreach ($roles as $r)
                    <option value="{{ strtolower($r->name) }}">{{ $r->name }}</option>
                @endforeach
            </select>
        </div>

        <input type="text" id="user-search-input" value="{{ $search }}" placeholder="Type name, mobile no. to search"
               class="w-64 sm:w-72 rounded border border-slate-300 bg-white px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
    </div>

    <!-- Users List Card -->
    <div class="sd-card overflow-hidden">
        <div class="flex items-center justify-between px-4 py-2.5 border-b border-[var(--color-border)]">
            <span class="text-sm font-semibold text-[var(--color-heading)]">Users List</span>
            <button type="button" id="expand-all-users" class="text-xs font-semibold text-[var(--color-heading)] hover:text-[var(--color-primary)]">
                Expand All &#8964;
            </button>
        </div>

        <div class="divide-y divide-[var(--color-border)]">
            @forelse ($users as $u)
                @php
                    $roleNames = $u->centreUsers->map(fn($cu) => strtolower($cu->role?->name ?? ''))->filter()->implode(' ');
                @endphp
                <div class="user-row"
                     data-search="{{ strtolower($u->name . ' ' . $u->username . ' ' . $u->email) }}"
                     data-roles="{{ $roleNames }}">
                    <div class="flex items-center justify-between px-4 py-2.5 hover:bg-teal-50/40 cursor-pointer user-row-header"
                         onclick="this.nextElementSibling.classList.toggle('hidden')">
                        <div class="flex items-center gap-2 text-[13px]">
                            <span class="text-slate-400 text-xs">&gt;</span>
                            <span class="font-medium text-slate-900">{{ $u->name }}</span>
                            <span class="text-slate-500">- {{ $u->username }}</span>
                            @if ($u->user_type === 'main_dairy_admin')
                                <span class="text-xs text-pink-600 font-medium">(Owner)</span>
                            @elseif ($u->user_type === 'centre_admin')
                                <span class="text-xs text-[var(--color-primary)] font-medium">(Centre Admin)</span>
                            @endif
                        </div>

                        <div class="flex items-center gap-3" onclick="event.stopPropagation()">
                            @if (auth()->user()->hasPermission('users', 'edit'))
                                <a href="{{ route('users.edit', $u) }}"
                                   class="text-xs font-semibold text-[var(--color-heading)] hover:text-[var(--color-primary)]">
                                    + Add Permission
                                </a>
                            @endif
                        </div>
                    </div>

                    <!-- Expanded Details -->
                    <div class="hidden bg-slate-50/70 px-8 py-3 border-t border-[var(--color-border)] text-xs space-y-2 user-row-body">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="text-slate-600">
                                Email: <strong class="text-slate-800">{{ $u->email }}</strong>
                                &bull; Status:
                                <span class="font-semibold {{ $u->is_active ? 'text-[var(--color-primary)]' : 'text-red-600' }}">
                                    {{ $u->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                            <div class="flex items-center gap-3">
                                @if (auth()->user()->hasPermission('users', 'edit'))
                                    <a href="{{ route('users.edit', $u) }}" class="font-semibold text-[var(--color-primary)] hover:underline">Edit User</a>
                                @endif
                                @if (auth()->user()->hasPermission('users', 'delete') && $u->id !== auth()->id())
                                    <form method="POST" action="{{ route('users.destroy', $u) }}" class="inline"
                                          onsubmit="return confirm('Delete this user?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-semibold text-red-600 hover:underline">Delete</button>
                                    </form>
                                @endif
                            </div>
                        </div>

                        @if ($u->centreUsers->isNotEmpty())
                            <div class="space-y-1 pt-1">
                                @foreach ($u->centreUsers as $cu)
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-medium text-slate-800">{{ $cu->centre?->name }}</span>
                                        <span class="text-slate-500">({{ $cu->role?->name ?? 'No Role' }})</span>
                                        <span class="rounded-full px-2 py-0.5 text-[11px] font-semibold {{ $cu->is_active ? 'bg-teal-50 text-[var(--color-primary)]' : 'bg-red-50 text-red-600' }}">
                                            {{ $cu->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-slate-500">No centres assigned.</p>
                        @endif
                    </div>
                </div>
            @empty
                <div class="px-4 py-8 text-center text-slate-500 text-sm">No users found.</div>
            @endforelse
        </div>

        @if ($users->hasPages())
            <div class="px-4 py-2.5 border-t border-[var(--color-border)] bg-white">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>

<script>
    const searchInput = document.getElementById('user-search-input');
    const roleFilter = document.getElementById('user-role-filter');

    function filterUsers() {
        const q = (searchInput?.value || '').trim().toLowerCase();
        const r = (roleFilter?.value || '').trim().toLowerCase();
        document.querySelectorAll('.user-row').forEach(row => {
            const matchSearch = !q || row.dataset.search.includes(q);
            const matchRole = !r || row.dataset.roles.includes(r);
            row.style.display = matchSearch && matchRole ? '' : 'none';
        });
    }

    searchInput?.addEventListener('input', filterUsers);
    roleFilter?.addEventListener('change', filterUsers);

    let allExpanded = false;
    document.getElementById('expand-all-users')?.addEventListener('click', function () {
        allExpanded = !allExpanded;
        document.querySelectorAll('.user-row-body').forEach(b => {
            b.classList.toggle('hidden', !allExpanded);
        });
    });
</script>
@endsection
