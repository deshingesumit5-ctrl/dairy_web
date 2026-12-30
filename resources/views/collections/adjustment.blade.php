@extends('layouts.app')

@section('title', 'Collection Adjustment - Shriraj Dairy')

@section('content')
<div class="space-y-4">
    <div class="flex items-center gap-2 text-sm">
        <a href="{{ route('collections.index') }}" class="inline-flex items-center justify-center h-8 w-8 rounded-full hover:bg-slate-200 text-slate-700 transition">
            &larr;
        </a>
        <h1 class="text-base font-bold text-[var(--color-heading)]">Collection adjustment</h1>
    </div>

    <form method="GET" action="{{ route('collections.adjustment') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4 items-center">
        <div class="flex items-center gap-3">
            <label class="w-20 text-xs font-medium text-slate-600">Date :</label>
            <select name="period" class="flex-1 rounded border border-slate-300 bg-white px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                @foreach ($periods as $p)
                    <option value="{{ $p['value'] }}" {{ $selectedPeriod === $p['value'] ? 'selected' : '' }}>{{ $p['label'] }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex items-center gap-3">
            <label class="w-20 text-xs font-medium text-slate-600">Farmer :</label>
            <input name="farmer_code" type="text" value="{{ $farmerCode }}" placeholder="Farmer Code"
                   class="flex-1 rounded border border-slate-300 bg-white px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
        </div>

        <div class="flex items-center gap-3">
            <label class="w-20 text-xs font-medium text-slate-600">Shift :</label>
            <select name="shift" class="flex-1 rounded border border-slate-300 bg-white px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                @foreach (['All', 'Morning', 'Evening'] as $s)
                    <option value="{{ $s }}" {{ $shift === $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex items-center gap-3">
            <label class="w-20 text-xs font-medium text-slate-600">Milk :</label>
            <select name="milk" class="flex-1 rounded border border-slate-300 bg-white px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                @foreach (['All', 'Cow', 'Buffalo'] as $m)
                    <option value="{{ $m }}" {{ $milk === $m ? 'selected' : '' }}>{{ $m }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded bg-[var(--color-primary)] px-5 py-1.5 text-sm font-semibold text-white hover:bg-[var(--color-primary-hover)] transition">
                Search
            </button>
        </div>
    </form>

    <div class="sd-card overflow-hidden">
        <div class="flex items-center justify-between px-4 py-2.5 border-b border-[var(--color-border)]">
            <span class="text-sm font-semibold text-[var(--color-heading)]">Collections</span>
            <form method="GET" action="{{ route('collections.adjustment') }}">
                <input type="hidden" name="period" value="{{ $selectedPeriod }}">
                <input type="text" name="search" value="{{ $search }}" placeholder="Search"
                       class="w-48 rounded border border-slate-300 bg-white px-3 py-1 text-sm focus:border-[var(--color-primary)] focus:outline-none">
            </form>
        </div>

        @if ($collections->isEmpty())
            <div class="p-8 text-center text-slate-600 text-sm">No Records Found.</div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full border-collapse text-[13px]">
                    <thead class="bg-slate-50 text-left text-xs font-semibold text-slate-700 border-b border-[var(--color-border)]">
                        <tr>
                            <th class="px-3 py-2 border-r border-[var(--color-border)]">Date</th>
                            <th class="px-3 py-2 border-r border-[var(--color-border)]">Code</th>
                            <th class="px-3 py-2 border-r border-[var(--color-border)]">Name</th>
                            <th class="px-3 py-2 border-r border-[var(--color-border)]">Shift</th>
                            <th class="px-3 py-2 border-r border-[var(--color-border)]">Milk</th>
                            <th class="px-3 py-2 border-r border-[var(--color-border)] text-right">Quantity</th>
                            <th class="px-3 py-2 border-r border-[var(--color-border)] text-right">FAT</th>
                            <th class="px-3 py-2 border-r border-[var(--color-border)] text-right">SNF</th>
                            <th class="px-3 py-2 border-r border-[var(--color-border)] text-right">CLR</th>
                            <th class="px-3 py-2 text-right">Rate</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--color-border)]">
                        @foreach ($collections as $c)
                            <tr>
                                <td class="px-3 py-1.5 border-r border-[var(--color-border)]">{{ $c->collection_date?->format('d/m/Y') }}</td>
                                <td class="px-3 py-1.5 border-r border-[var(--color-border)]">{{ $c->farmer_code }}</td>
                                <td class="px-3 py-1.5 border-r border-[var(--color-border)]">{{ $c->farmer_name }}</td>
                                <td class="px-3 py-1.5 border-r border-[var(--color-border)]">{{ $c->shift }}</td>
                                <td class="px-3 py-1.5 border-r border-[var(--color-border)]">{{ $c->milk_type }}</td>
                                <td class="px-3 py-1.5 border-r border-[var(--color-border)] text-right">{{ $c->quantity }}</td>
                                <td class="px-3 py-1.5 border-r border-[var(--color-border)] text-right">{{ $c->fat ?? '-' }}</td>
                                <td class="px-3 py-1.5 border-r border-[var(--color-border)] text-right">{{ $c->snf ?? '-' }}</td>
                                <td class="px-3 py-1.5 border-r border-[var(--color-border)] text-right">{{ $c->clr ?? '-' }}</td>
                                <td class="px-3 py-1.5 text-right">{{ $c->rate ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
