@extends('layouts.app')

@section('title', 'Centre Master - Shriraj Dairy')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Centre Master</h1>
            <p class="text-sm text-slate-500">Manage dairy centres, user limits, and centre admins.</p>
        </div>
        @if (auth()->user()->hasPermission('centres', 'add'))
            <a href="{{ route('centres.create') }}"
               class="inline-flex items-center justify-center rounded-xl bg-[#F97316] px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-orange-600 transition">
                + Add Centre
            </a>
        @endif
    </div>

    <form method="GET" action="{{ route('centres.index') }}" class="flex gap-2 max-w-md">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search by code, name, or city..."
               class="flex-1 rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-[#F97316] focus:outline-none">
        <button type="submit" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Search</button>
    </form>

    <div class="bg-white rounded-2xl border border-orange-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-orange-100 text-sm">
                <thead class="bg-orange-50/60 text-left text-xs font-semibold uppercase tracking-wider text-slate-600">
                    <tr>
                        <th class="px-4 py-3.5">Code</th>
                        <th class="px-4 py-3.5">Centre Name</th>
                        <th class="px-4 py-3.5">Centre Admin</th>
                        <th class="px-4 py-3.5">Users (Active / Limit)</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($centres as $centre)
                        <tr class="hover:bg-orange-50/30">
                            <td class="px-4 py-3.5 font-mono font-semibold text-[#F97316]">{{ $centre->centre_code }}</td>
                            <td class="px-4 py-3.5 font-medium text-slate-900">{{ $centre->name }}</td>
                            <td class="px-4 py-3.5 text-slate-600">{{ $centre->adminUser?->name ?? 'Unassigned' }}</td>
                            <td class="px-4 py-3.5">
                                <span class="font-semibold text-slate-800">{{ $centre->activeUserCount() }}</span>
                                <span class="text-slate-400">/ {{ $centre->user_limit }}</span>
                                <span class="ml-1 text-xs text-slate-500">({{ $centre->availableSlots() }} left)</span>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $centre->status === 'active' ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-red-50 text-red-700 ring-1 ring-red-200' }}">
                                    {{ ucfirst($centre->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-right space-x-2">
                                @if (auth()->user()->hasPermission('centres', 'edit'))
                                    <a href="{{ route('centres.edit', $centre) }}" class="text-xs font-semibold text-[#F97316] hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('centres.toggle-status', $centre) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-xs font-semibold text-slate-600 hover:text-slate-900">
                                            {{ $centre->status === 'active' ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-500">No centres found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($centres->hasPages())
            <div class="px-4 py-3 border-t border-orange-100">{{ $centres->links() }}</div>
        @endif
    </div>
</div>
@endsection
