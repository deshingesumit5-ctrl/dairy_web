@extends('layouts.app')

@section('title', 'Collections - Shriraj Dairy')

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
    <!-- Top Header & Action Links -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2">
            <span class="inline-flex h-7 w-7 items-center justify-center rounded-md bg-teal-50 text-[var(--color-primary)]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
            </span>
            <h1 class="text-lg font-bold text-[var(--color-heading)]">Collections</h1>
        </div>

        <div class="flex flex-wrap items-center gap-4 text-xs sm:text-sm font-semibold text-[var(--color-heading)]">
            <a href="{{ route('collections.create') }}" class="hover:text-[var(--color-primary)] transition">+ Add Collection</a>
            <a href="{{ route('collections.adjustment') }}" class="hover:text-[var(--color-primary)] transition">$ Collection adjustment</a>
            <button type="button" onclick="openUpdateRateModal()" class="hover:text-[var(--color-primary)] transition">&#8377; Update Collection Rate</button>
            <a href="{{ route('collections.import') }}" class="hover:text-[var(--color-primary)] transition">Import Collection</a>
        </div>
    </div>

    <!-- Filters -->
    <form method="GET" action="{{ route('collections.index') }}" class="flex flex-wrap items-center gap-4">
        <div class="flex items-center gap-2">
            <label class="text-xs font-medium text-slate-600">Date :</label>
            <input type="date" name="date" value="{{ $date }}"
                   class="rounded border border-slate-300 bg-white px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
        </div>

        <div class="flex items-center gap-2">
            <label class="text-xs font-medium text-slate-600">Shift :</label>
            <select name="shift" class="w-36 rounded border border-slate-300 bg-white px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                @foreach (['All', 'Morning', 'Evening'] as $s)
                    <option value="{{ $s }}" {{ $shift === $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex items-center gap-2">
            <label class="text-xs font-medium text-slate-600">Milk :</label>
            <select name="milk" class="w-36 rounded border border-slate-300 bg-white px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                @foreach (['All', 'Cow', 'Buffalo'] as $m)
                    <option value="{{ $m }}" {{ $milk === $m ? 'selected' : '' }}>{{ $m }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="rounded bg-[var(--color-primary)] px-5 py-1.5 text-sm font-semibold text-white hover:bg-[var(--color-primary-hover)] transition">
            Search
        </button>
    </form>

    <!-- Table Card -->
    <div class="sd-card overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-2.5 border-b border-[var(--color-border)]">
            <span class="text-sm font-semibold text-[var(--color-heading)]">Collections</span>
            <span class="text-xs font-semibold text-slate-700">Accepted: <span class="text-[var(--color-primary)]">{{ $acceptedCount }}</span></span>
            <form method="GET" action="{{ route('collections.index') }}">
                <input type="hidden" name="date" value="{{ $date }}">
                <input type="hidden" name="shift" value="{{ $shift }}">
                <input type="hidden" name="milk" value="{{ $milk }}">
                <input type="text" name="search" value="{{ $search }}" placeholder="Search"
                       class="w-48 sm:w-56 rounded border border-slate-300 bg-white px-3 py-1 text-sm focus:border-[var(--color-primary)] focus:outline-none">
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full border-collapse text-[13px]">
                <thead class="bg-slate-50 text-left text-xs font-semibold text-slate-700 border-b border-[var(--color-border)]">
                    <tr>
                        <th class="px-3 py-2 border-r border-[var(--color-border)] whitespace-nowrap">{!! $sortLink('farmer_code', 'Code') !!}</th>
                        <th class="px-3 py-2 border-r border-[var(--color-border)] whitespace-nowrap">{!! $sortLink('farmer_name', 'Name') !!}</th>
                        <th class="px-3 py-2 border-r border-[var(--color-border)] whitespace-nowrap">Shift</th>
                        <th class="px-3 py-2 border-r border-[var(--color-border)] whitespace-nowrap">Milk</th>
                        <th class="px-3 py-2 border-r border-[var(--color-border)] whitespace-nowrap text-right">Quantity</th>
                        <th class="px-3 py-2 border-r border-[var(--color-border)] whitespace-nowrap text-right">FAT</th>
                        <th class="px-3 py-2 border-r border-[var(--color-border)] whitespace-nowrap text-right">SNF</th>
                        <th class="px-3 py-2 border-r border-[var(--color-border)] whitespace-nowrap text-right">CLR</th>
                        <th class="px-3 py-2 border-r border-[var(--color-border)] whitespace-nowrap text-right">Rate</th>
                        <th class="px-3 py-2 border-r border-[var(--color-border)] whitespace-nowrap text-right">Amount</th>
                        <th class="px-3 py-2 text-center whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--color-border)]">
                    @forelse ($collections as $c)
                        <tr class="hover:bg-teal-50/40 transition">
                            <td class="px-3 py-1.5 border-r border-[var(--color-border)] font-medium text-slate-900 whitespace-nowrap">{{ $c->farmer_code }}</td>
                            <td class="px-3 py-1.5 border-r border-[var(--color-border)] text-slate-800 whitespace-nowrap">{{ $c->farmer_name }}</td>
                            <td class="px-3 py-1.5 border-r border-[var(--color-border)] text-slate-700 whitespace-nowrap">{{ substr($c->shift, 0, 1) }}</td>
                            <td class="px-3 py-1.5 border-r border-[var(--color-border)] text-slate-700 whitespace-nowrap">{{ substr($c->milk_type, 0, 1) }}</td>
                            <td class="px-3 py-1.5 border-r border-[var(--color-border)] text-right text-slate-800 whitespace-nowrap">{{ number_format((float) $c->quantity, 2) }}</td>
                            <td class="px-3 py-1.5 border-r border-[var(--color-border)] text-right text-slate-700 whitespace-nowrap">{{ $c->fat !== null ? number_format((float) $c->fat, 1) : '-' }}</td>
                            <td class="px-3 py-1.5 border-r border-[var(--color-border)] text-right text-slate-700 whitespace-nowrap">{{ $c->snf !== null ? number_format((float) $c->snf, 1) : '-' }}</td>
                            <td class="px-3 py-1.5 border-r border-[var(--color-border)] text-right text-slate-700 whitespace-nowrap">{{ $c->clr !== null ? number_format((float) $c->clr, 1) : '-' }}</td>
                            <td class="px-3 py-1.5 border-r border-[var(--color-border)] text-right text-slate-700 whitespace-nowrap">{{ $c->rate !== null ? number_format((float) $c->rate, 2) : '-' }}</td>
                            <td class="px-3 py-1.5 border-r border-[var(--color-border)] text-right font-medium text-slate-900 whitespace-nowrap">{{ $c->amount !== null ? number_format((float) $c->amount, 2) : '-' }}</td>
                            <td class="px-3 py-1.5 text-center whitespace-nowrap">
                                <a href="{{ route('collections.edit', $c) }}" title="Edit" class="inline-flex text-[var(--color-heading)] hover:text-[var(--color-primary)]">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="px-4 py-8 text-center text-slate-500">No collections found for this date.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($collections->hasPages())
            <div class="px-4 py-2.5 border-t border-[var(--color-border)]">{{ $collections->links() }}</div>
        @endif
    </div>
</div>

<!-- Update Collection Rate Modal -->
<div id="update-rate-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <div class="bg-white rounded-lg border border-[var(--color-border)] shadow-xl w-full max-w-sm overflow-hidden">
        <div class="flex items-center justify-between px-4 py-3 bg-[var(--color-modal-header)] border-b border-[var(--color-border)]">
            <h3 class="text-sm font-bold text-slate-800">Update Collection Rate</h3>
            <button type="button" onclick="closeUpdateRateModal()" class="text-slate-600 hover:text-slate-900 text-lg leading-none">&times;</button>
        </div>
        <form method="POST" action="{{ route('collections.update-rate') }}" class="p-4 space-y-4">
            @csrf
            <input type="hidden" name="date" value="{{ $date }}">
            <p class="text-sm text-slate-700">Are you sure to Update rate's for all collections with current rate card?</p>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeUpdateRateModal()" class="rounded border border-slate-300 bg-slate-100 px-5 py-1.5 text-xs font-medium text-slate-700">No</button>
                <button type="submit" class="rounded bg-[var(--color-primary)] px-5 py-1.5 text-xs font-semibold text-white">Save</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openUpdateRateModal() {
        document.getElementById('update-rate-modal').classList.remove('hidden');
        document.getElementById('update-rate-modal').classList.add('flex');
    }
    function closeUpdateRateModal() {
        document.getElementById('update-rate-modal').classList.add('hidden');
        document.getElementById('update-rate-modal').classList.remove('flex');
    }
</script>
@endsection
