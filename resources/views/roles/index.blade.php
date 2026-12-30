@extends('layouts.app')

@section('title', 'Role Management - Shriraj Dairy')

@section('content')
<div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2 text-sm">
            <a href="{{ route('organizations.index') }}" class="inline-flex items-center justify-center h-8 w-8 rounded-full hover:bg-slate-200 text-slate-700 transition">
                &larr;
            </a>
            <h1 class="text-base font-bold text-[var(--color-heading)]">
                Role Management
                @if (!empty($organization))
                    <span class="font-normal">({{ $organization->name }})</span>
                @endif
            </h1>
        </div>

        @if (auth()->user()->hasPermission('roles', 'add'))
            <a href="{{ route('roles.create') }}"
               class="text-sm font-semibold text-[var(--color-heading)] hover:text-[var(--color-primary)] transition">
                + Add Role
            </a>
        @endif
    </div>

    <div class="sd-card overflow-hidden">
        <div class="flex items-center justify-between px-4 py-2.5 border-b border-[var(--color-border)]">
            <span class="text-sm font-semibold text-[var(--color-heading)]">Role Management</span>
            <input type="text" id="role-search-input" placeholder="Search"
                   class="w-48 sm:w-64 rounded border border-slate-300 bg-white px-3 py-1 text-sm focus:border-[var(--color-primary)] focus:outline-none">
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full border-collapse text-[13px]">
                <thead class="bg-slate-50 text-left text-xs font-semibold text-slate-700 border-b border-[var(--color-border)]">
                    <tr>
                        <th class="px-3 py-2 border-r border-[var(--color-border)] w-16">SrNo</th>
                        <th class="px-3 py-2 border-r border-[var(--color-border)]">Name</th>
                        <th class="px-3 py-2 border-r border-[var(--color-border)]">Level</th>
                        <th class="px-3 py-2 border-r border-[var(--color-border)]">Flexible</th>
                        <th class="px-3 py-2 border-r border-[var(--color-border)]">Users Count</th>
                        <th class="px-3 py-2 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--color-border)]">
                    @forelse ($roles as $idx => $role)
                        <tr class="hover:bg-teal-50/40 role-row"
                            data-search="{{ strtolower($role->name . ' ' . $role->level) }}">
                            <td class="px-3 py-1.5 border-r border-[var(--color-border)] text-slate-600">
                                {{ $roles->firstItem() + $idx }}
                            </td>
                            <td class="px-3 py-1.5 border-r border-[var(--color-border)] font-medium text-slate-900">
                                {{ $role->name }}
                            </td>
                            <td class="px-3 py-1.5 border-r border-[var(--color-border)] text-slate-700">
                                {{ $role->level }}
                            </td>
                            <td class="px-3 py-1.5 border-r border-[var(--color-border)] text-slate-700">
                                {{ $role->is_flexible ? 'Yes' : 'No' }}
                            </td>
                            <td class="px-3 py-1.5 border-r border-[var(--color-border)] text-slate-700">
                                {{ $role->centre_users_count ?? 0 }}
                            </td>
                            <td class="px-3 py-1.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    @if (auth()->user()->hasPermission('roles', 'edit'))
                                        <a href="{{ route('roles.edit', $role) }}" class="text-xs font-semibold text-[var(--color-primary)] hover:underline">Edit</a>
                                    @endif
                                    @if (auth()->user()->hasPermission('roles', 'delete'))
                                        <form method="POST" action="{{ route('roles.destroy', $role) }}" class="inline"
                                              onsubmit="return confirm('Delete this role?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-semibold text-red-600 hover:underline">Delete</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-slate-500">No roles found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($roles->hasPages())
            <div class="px-4 py-2.5 border-t border-[var(--color-border)]">{{ $roles->links() }}</div>
        @endif
    </div>
</div>

<script>
    document.getElementById('role-search-input')?.addEventListener('input', function () {
        const q = this.value.trim().toLowerCase();
        document.querySelectorAll('.role-row').forEach(row => {
            row.style.display = !q || row.dataset.search.includes(q) ? '' : 'none';
        });
    });
</script>
@endsection
