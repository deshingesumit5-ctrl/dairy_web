@extends('layouts.app')

@section('title', 'Role Master - Shriraj Dairy')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Role Master</h1>
            <p class="text-sm text-slate-500">Manage Main Dairy and Centre-level custom roles.</p>
        </div>
        @if (auth()->user()->hasPermission('roles', 'add'))
            <a href="{{ route('roles.create') }}"
               class="inline-flex items-center justify-center rounded-xl bg-[#F97316] px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-orange-600 transition">
                + Add Role
            </a>
        @endif
    </div>

    <div class="bg-white rounded-2xl border border-orange-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-orange-100 text-sm">
                <thead class="bg-orange-50/60 text-left text-xs font-semibold uppercase tracking-wider text-slate-600">
                    <tr>
                        <th class="px-4 py-3.5">Role Name</th>
                        <th class="px-4 py-3.5">Level</th>
                        <th class="px-4 py-3.5">Centre</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($roles as $role)
                        <tr class="hover:bg-orange-50/30">
                            <td class="px-4 py-3.5 font-semibold text-slate-900">{{ $role->name }}</td>
                            <td class="px-4 py-3.5">{{ ucwords(str_replace('_', ' ', $role->level)) }}</td>
                            <td class="px-4 py-3.5 text-slate-600">{{ $role->centre?->name ?? 'Global / Default' }}</td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $role->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                                    {{ $role->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-right">
                                @if (auth()->user()->hasPermission('roles', 'edit') && (auth()->user()->isMainDairyAdmin() || $role->centre_id === auth()->user()->activeCentreId()))
                                    <a href="{{ route('roles.edit', $role) }}" class="text-xs font-semibold text-[#F97316] hover:underline">Edit</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">No roles found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($roles->hasPages())
            <div class="px-4 py-3 border-t border-orange-100">{{ $roles->links() }}</div>
        @endif
    </div>
</div>
@endsection
