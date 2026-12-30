@extends('layouts.app')

@section('title', 'Farmers - Shriraj Dairy')

@section('content')
@php
    $sortLink = function (string $column, string $label) use ($sort, $direction) {
        $nextDir = ($sort === $column && $direction === 'asc') ? 'desc' : 'asc';
        $url = request()->fullUrlWithQuery(['sort' => $column, 'direction' => $nextDir]);
        $arrow = $sort === $column ? ($direction === 'asc' ? '↑' : '↓') : '⇅';
        return '<a href="' . e($url) . '" class="inline-flex items-center gap-1 hover:text-[var(--color-primary)]">' . e($label) . '<span class="text-[11px] text-slate-400">' . $arrow . '</span></a>';
    };
@endphp

<div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2">
            <span class="inline-flex h-7 w-7 items-center justify-center rounded-md bg-teal-50 text-[var(--color-primary)]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </span>
            <h1 class="text-lg font-bold text-[var(--color-heading)]">Farmers</h1>
        </div>

        <a href="{{ route('farmers.create') }}"
           class="text-sm font-semibold text-[var(--color-heading)] hover:text-[var(--color-primary)] transition">
            + Add Farmer
        </a>
    </div>

    <div class="sd-card overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-2.5 border-b border-[var(--color-border)] bg-white">
            <span class="text-sm font-semibold text-[var(--color-heading)]">Farmers</span>

            <div class="flex flex-wrap items-center gap-5 text-xs font-semibold text-slate-700">
                <span>Active : <span class="text-[var(--color-primary)]">{{ $activeCount }}</span></span>
                <span>Inactive : <span class="text-red-600">{{ $inactiveCount }}</span></span>
                <span>Total : <span>{{ $totalCount }}</span></span>
            </div>

            <form method="GET" action="{{ route('farmers.index') }}">
                <input type="text" name="search" value="{{ $search }}" placeholder="Search"
                       class="w-48 sm:w-56 rounded border border-slate-300 bg-white px-3 py-1 text-sm focus:border-[var(--color-primary)] focus:outline-none">
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full border-collapse text-[13px]">
                <thead class="bg-slate-50 text-left text-xs font-semibold text-slate-700 border-b border-[var(--color-border)]">
                    <tr>
                        <th class="px-3 py-2 border-r border-[var(--color-border)] whitespace-nowrap">{!! $sortLink('farmer_code', 'Farmer Code') !!}</th>
                        <th class="px-3 py-2 border-r border-[var(--color-border)] whitespace-nowrap">{!! $sortLink('first_name', 'Farmer Name') !!}</th>
                        <th class="px-3 py-2 border-r border-[var(--color-border)] whitespace-nowrap">{!! $sortLink('name_english', 'Name English') !!}</th>
                        <th class="px-3 py-2 border-r border-[var(--color-border)] whitespace-nowrap">{!! $sortLink('vlc_name', 'VLC') !!}</th>
                        <th class="px-3 py-2 border-r border-[var(--color-border)] whitespace-nowrap">{!! $sortLink('status', 'Status') !!}</th>
                        <th class="px-3 py-2 border-r border-[var(--color-border)] whitespace-nowrap">Phone Number</th>
                        <th class="px-3 py-2 border-r border-[var(--color-border)] whitespace-nowrap">FSSAI Code</th>
                        <th class="px-3 py-2 border-r border-[var(--color-border)] whitespace-nowrap">Aadhar Number</th>
                        <th class="px-3 py-2 border-r border-[var(--color-border)] whitespace-nowrap">Farmer ID</th>
                        <th class="px-3 py-2 text-center whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--color-border)]">
                    @forelse ($farmers as $farmer)
                        <tr class="hover:bg-teal-50/40 transition">
                            <td class="px-3 py-1.5 border-r border-[var(--color-border)] font-medium text-slate-900 whitespace-nowrap">{{ $farmer->farmer_code }}</td>
                            <td class="px-3 py-1.5 border-r border-[var(--color-border)] text-slate-800 whitespace-nowrap">{{ $farmer->full_name }}</td>
                            <td class="px-3 py-1.5 border-r border-[var(--color-border)] text-slate-700 whitespace-nowrap">{{ $farmer->name_english ?: '-' }}</td>
                            <td class="px-3 py-1.5 border-r border-[var(--color-border)] text-slate-700 whitespace-nowrap">{{ $farmer->vlc_name ?: '-' }}</td>
                            <td class="px-3 py-1.5 border-r border-[var(--color-border)] whitespace-nowrap">
                                <span class="text-xs font-semibold {{ $farmer->status === 'active' ? 'text-[var(--color-primary)]' : 'text-red-600' }}">
                                    {{ ucfirst($farmer->status) }}
                                </span>
                            </td>
                            <td class="px-3 py-1.5 border-r border-[var(--color-border)] text-slate-700 whitespace-nowrap">{{ $farmer->phone_number ?: '-' }}</td>
                            <td class="px-3 py-1.5 border-r border-[var(--color-border)] text-slate-700 whitespace-nowrap">{{ $farmer->fssai_code ?: '-' }}</td>
                            <td class="px-3 py-1.5 border-r border-[var(--color-border)] text-slate-700 whitespace-nowrap">{{ $farmer->aadhar_number ?: '-' }}</td>
                            <td class="px-3 py-1.5 border-r border-[var(--color-border)] text-slate-700 whitespace-nowrap">{{ $farmer->farmer_id_code ?: '-' }}</td>
                            <td class="px-3 py-1.5 text-center whitespace-nowrap">
                                <a href="{{ route('farmers.show', $farmer) }}" title="View Details"
                                   class="inline-flex items-center justify-center p-1 text-[var(--color-heading)] hover:text-[var(--color-primary)]">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-4 py-8 text-center text-slate-500">No farmers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($farmers->hasPages())
            <div class="px-4 py-2.5 border-t border-[var(--color-border)] bg-white">
                {{ $farmers->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
