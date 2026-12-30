@extends('layouts.app')

@section('title', 'Centres List - Shriraj Dairy')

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
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="flex items-center gap-2">
            <span class="inline-flex h-7 w-7 items-center justify-center rounded-md bg-teal-50 text-[var(--color-primary)]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </span>
            <h1 class="text-lg font-bold text-[var(--color-heading)]">Centres List</h1>
        </div>

        @if (auth()->user()->hasPermission('centres', 'add'))
            <button type="button" onclick="openCentreModal()"
                class="inline-flex items-center gap-1.5 text-sm font-semibold text-[var(--color-heading)] hover:text-[var(--color-primary)] transition">
                <span>+ Add New Center</span>
            </button>
        @endif
    </div>

    <!-- Filters -->
    <form method="GET" action="{{ route('centres.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-center">
        <input type="hidden" name="search" value="{{ $search }}">

        <div class="flex items-center gap-2">
            <label for="filter_block" class="text-xs font-medium text-slate-600 whitespace-nowrap">Block :</label>
            <select id="filter_block" name="block_id" onchange="this.form.submit()"
                class="flex-1 rounded border border-slate-300 bg-white px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                <option value="">All</option>
                @foreach ($blocks as $blk)
                    <option value="{{ $blk->id }}" {{ (string) $blockId === (string) $blk->id ? 'selected' : '' }}>{{ $blk->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex items-center gap-2">
            <label for="filter_cc" class="text-xs font-medium text-slate-600 whitespace-nowrap">Chilling Center :</label>
            <select id="filter_cc" name="chilling_center_id" onchange="this.form.submit()"
                class="flex-1 rounded border border-slate-300 bg-white px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                <option value="">All</option>
                @foreach ($chillingCenters as $cc)
                    <option value="{{ $cc->id }}" {{ (string) $chillingCenterId === (string) $cc->id ? 'selected' : '' }}>{{ $cc->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex items-center gap-2">
            <label for="filter_vr" class="text-xs font-medium text-slate-600 whitespace-nowrap">Vehicle Route :</label>
            <select id="filter_vr" name="vehicle_route_id" onchange="this.form.submit()"
                class="flex-1 rounded border border-slate-300 bg-white px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                <option value="">All</option>
                @foreach ($vehicleRoutes as $vr)
                    <option value="{{ $vr->id }}" {{ (string) $vehicleRouteId === (string) $vr->id ? 'selected' : '' }}>{{ $vr->name }}</option>
                @endforeach
            </select>
        </div>
    </form>

    <!-- Table Card -->
    <div class="sd-card overflow-hidden">
        <!-- Card Top Bar with Search -->
        <div class="flex items-center justify-between px-4 py-2.5 border-b border-[var(--color-border)] bg-white">
            <span class="text-sm font-semibold text-[var(--color-heading)]">Centers</span>
            <form method="GET" action="{{ route('centres.index') }}" class="flex items-center gap-2">
                <input type="hidden" name="block_id" value="{{ $blockId }}">
                <input type="hidden" name="chilling_center_id" value="{{ $chillingCenterId }}">
                <input type="hidden" name="vehicle_route_id" value="{{ $vehicleRouteId }}">
                <input type="text" name="search" value="{{ $search }}" placeholder="Search"
                    class="w-48 sm:w-64 rounded border border-slate-300 bg-white px-3 py-1 text-sm focus:border-[var(--color-primary)] focus:outline-none">
            </form>
        </div>

        <!-- Compact Bordered Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full border-collapse text-[13px]">
                <thead class="bg-slate-50 text-left text-xs font-semibold text-slate-700 border-b border-[var(--color-border)]">
                    <tr>
                        <th class="px-3 py-2 border-r border-[var(--color-border)] whitespace-nowrap">{!! $sortLink('centre_code', 'Code') !!}</th>
                        <th class="px-3 py-2 border-r border-[var(--color-border)] whitespace-nowrap">{!! $sortLink('name_marathi', 'Name (mother tongue)') !!}</th>
                        <th class="px-3 py-2 border-r border-[var(--color-border)] whitespace-nowrap">{!! $sortLink('name', 'Name English') !!}</th>
                        <th class="px-3 py-2 border-r border-[var(--color-border)] whitespace-nowrap">{!! $sortLink('village', 'Village') !!}</th>
                        <th class="px-3 py-2 border-r border-[var(--color-border)] whitespace-nowrap">{!! $sortLink('taluka', 'Taluka') !!}</th>
                        <th class="px-3 py-2 border-r border-[var(--color-border)] whitespace-nowrap">{!! $sortLink('district', 'District') !!}</th>
                        <th class="px-3 py-2 border-r border-[var(--color-border)] whitespace-nowrap">Centre Admin</th>
                        <th class="px-3 py-2 border-r border-[var(--color-border)] whitespace-nowrap">Users</th>
                        <th class="px-3 py-2 border-r border-[var(--color-border)] whitespace-nowrap">{!! $sortLink('created_at', 'Created') !!}</th>
                        <th class="px-3 py-2 border-r border-[var(--color-border)] whitespace-nowrap">{!! $sortLink('collection_type', 'Type') !!}</th>
                        <th class="px-3 py-2 border-r border-[var(--color-border)] whitespace-nowrap">Status</th>
                        <th class="px-3 py-2 whitespace-nowrap">Subscription</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--color-border)]">
                    @forelse ($centres as $centre)
                        <tr onclick="window.location='{{ route('centres.show', $centre) }}'"
                            class="hover:bg-teal-50/40 cursor-pointer transition">
                            <td class="px-3 py-1.5 border-r border-[var(--color-border)] font-mono font-semibold text-[var(--color-primary)] whitespace-nowrap">
                                {{ $centre->centre_code }}
                            </td>
                            <td class="px-3 py-1.5 border-r border-[var(--color-border)] text-slate-800 whitespace-nowrap">
                                {{ $centre->name_marathi ?: '-' }}
                            </td>
                            <td class="px-3 py-1.5 border-r border-[var(--color-border)] font-medium text-slate-900 whitespace-nowrap">
                                {{ $centre->name }}
                            </td>
                            <td class="px-3 py-1.5 border-r border-[var(--color-border)] text-slate-700 whitespace-nowrap">
                                {{ $centre->village ?: '-' }}
                            </td>
                            <td class="px-3 py-1.5 border-r border-[var(--color-border)] text-slate-700 whitespace-nowrap">
                                {{ $centre->taluka ?: '-' }}
                            </td>
                            <td class="px-3 py-1.5 border-r border-[var(--color-border)] text-slate-700 whitespace-nowrap">
                                {{ $centre->district ?: '-' }}
                            </td>
                            <td class="px-3 py-1.5 border-r border-[var(--color-border)] text-slate-700 whitespace-nowrap">
                                {{ $centre->adminUser?->name ?? 'Unassigned' }}
                            </td>
                            <td class="px-3 py-1.5 border-r border-[var(--color-border)] whitespace-nowrap">
                                <span class="font-semibold text-slate-800">{{ $centre->activeUserCount() }}</span>
                                <span class="text-slate-400">/ {{ $centre->user_limit }}</span>
                            </td>
                            <td class="px-3 py-1.5 border-r border-[var(--color-border)] text-slate-600 whitespace-nowrap">
                                {{ $centre->created_at?->format('d/m/Y') }}
                            </td>
                            <td class="px-3 py-1.5 border-r border-[var(--color-border)] text-slate-700 whitespace-nowrap">
                                {{ $centre->chilling_center_id ? 'CC' : 'VLC' }}
                            </td>
                            <td class="px-3 py-1.5 border-r border-[var(--color-border)] whitespace-nowrap">
                                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-semibold {{ $centre->status === 'active' ? 'bg-teal-50 text-[var(--color-primary)]' : 'bg-red-50 text-red-600' }}">
                                    {{ ucfirst($centre->status) }}
                                </span>
                            </td>
                            <td class="px-3 py-1.5 whitespace-nowrap">
                                <span class="text-xs font-medium {{ $centre->status === 'active' ? 'text-[var(--color-primary)]' : 'text-red-600' }}">
                                    {{ ucfirst($centre->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="px-4 py-8 text-center text-slate-500">No centres found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($centres->hasPages())
            <div class="px-4 py-2.5 border-t border-[var(--color-border)] bg-white">
                {{ $centres->links() }}
            </div>
        @endif
    </div>
</div>

@include('centres._modal')
@endsection
