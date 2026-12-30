@extends('layouts.app')

@section('title', ($collection ? 'Edit' : 'Add') . ' Collection - Shriraj Dairy')

@section('content')
@php
    $rejectReasons = [
        'OT-Abnormal',
        'Ethanol Positive',
        'COB Positive',
        'Heat Stability Positive',
        'Antibiotic Positive',
        'High FAT / SNF',
        'Low FAT / SNF',
        'Foreign Bodies (like hair, dirt and insects etc.)',
    ];
    $currentShift = old('shift', $collection?->shift ?? 'Morning');
    $currentMilk = old('milk_type', $collection?->milk_type ?? 'Cow');
@endphp

<div class="space-y-4">
    <div class="flex items-center justify-between gap-3">
        <div class="flex items-center gap-2 text-sm">
            <a href="{{ route('collections.index') }}" class="inline-flex items-center justify-center h-8 w-8 rounded-full hover:bg-slate-200 text-slate-700 transition">
                &larr;
            </a>
            <h1 class="text-base font-bold text-[var(--color-heading)]">{{ $collection ? 'Edit Collection' : 'Add Collection' }}</h1>
        </div>
        <span class="text-xs font-semibold text-[var(--color-heading)]">&#8635; Refresh Rate Chart</span>
    </div>

    <form method="POST"
          action="{{ $collection ? route('collections.update', $collection) : route('collections.store') }}"
          class="sd-card p-5 space-y-4"
          data-prevent-double-submit>
        @csrf
        @if ($collection) @method('PUT') @endif

        <!-- Top Controls: Date, Shift, Milk -->
        <div class="flex flex-wrap items-center gap-4">
            <div class="flex items-center gap-2">
                <label class="text-xs font-medium text-slate-600">Date:</label>
                <input id="col_date" name="collection_date" type="date" required
                       value="{{ old('collection_date', $collection?->collection_date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}"
                       class="rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
            </div>

            <div class="flex items-center gap-1.5">
                <input type="hidden" name="shift" id="shift_input" value="{{ $currentShift }}">
                <button type="button" onclick="setShift('Morning')" id="btn-shift-Morning"
                        class="rounded border px-3 py-1.5 text-xs font-medium transition {{ $currentShift === 'Morning' ? 'border-[var(--color-primary)] bg-teal-50 text-[var(--color-primary)]' : 'border-slate-300 text-slate-600' }}">
                    &#9728; Morning
                </button>
                <button type="button" onclick="setShift('Evening')" id="btn-shift-Evening"
                        class="rounded border px-3 py-1.5 text-xs font-medium transition {{ $currentShift === 'Evening' ? 'border-[var(--color-primary)] bg-teal-50 text-[var(--color-primary)]' : 'border-slate-300 text-slate-600' }}">
                    &#9790; Evening
                </button>
            </div>

            <div class="flex items-center gap-1.5">
                <span class="text-xs font-medium text-slate-600">Milk:</span>
                <input type="hidden" name="milk_type" id="milk_input" value="{{ $currentMilk }}">
                <button type="button" onclick="setMilk('Cow')" id="btn-milk-Cow"
                        class="rounded border px-3 py-1.5 text-xs font-medium transition {{ $currentMilk === 'Cow' ? 'border-[var(--color-primary)] bg-teal-50 text-[var(--color-primary)]' : 'border-slate-300 text-slate-600' }}">
                    Cow
                </button>
                <button type="button" onclick="setMilk('Buffalo')" id="btn-milk-Buffalo"
                        class="rounded border px-3 py-1.5 text-xs font-medium transition {{ $currentMilk === 'Buffalo' ? 'border-[var(--color-primary)] bg-teal-50 text-[var(--color-primary)]' : 'border-slate-300 text-slate-600' }}">
                    Buffalo
                </button>
            </div>
        </div>

        <!-- Main Grid: Customer Code, Liter, FAT, CLR, SNF, Rate -->
        <div class="border border-[var(--color-border)] rounded overflow-hidden">
            <div class="grid grid-cols-1 md:grid-cols-5 divide-y md:divide-y-0 md:divide-x divide-[var(--color-border)]">
                <div class="p-3">
                    <div class="flex items-center gap-1">
                        <input id="farmer_code" name="farmer_code" type="text" required placeholder="Customer Code"
                               value="{{ old('farmer_code', $collection?->farmer_code) }}"
                               class="w-full rounded border border-slate-300 px-2.5 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                        <button type="button" onclick="lookupFarmer()" class="rounded border border-slate-300 px-2.5 py-1.5 text-slate-600 hover:bg-slate-100" title="Search Farmer">&#128269;</button>
                    </div>
                    <input type="hidden" name="farmer_name" id="farmer_name_input" value="{{ old('farmer_name', $collection?->farmer_name) }}">
                    <p id="farmer_display" class="mt-1 text-xs font-medium text-[var(--color-heading)]">
                        {{ $collection?->farmer_name ?? '' }}
                    </p>
                </div>

                <div class="p-3">
                    <label class="block text-xs text-slate-500">Liter <span class="text-red-500">*</span></label>
                    <input name="quantity" type="number" step="0.01" min="0.01" required
                           value="{{ old('quantity', $collection?->quantity) }}"
                           class="mt-1 w-full border-b border-slate-300 py-1 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                </div>

                <div class="p-3">
                    <label class="block text-xs text-slate-500">FAT</label>
                    <input name="fat" type="number" step="0.1" min="0"
                           value="{{ old('fat', $collection?->fat) }}"
                           class="mt-1 w-full border-b border-slate-300 py-1 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                </div>

                <div class="p-3">
                    <label class="block text-xs text-slate-500">CLR</label>
                    <input name="clr" type="number" step="0.1" min="0"
                           value="{{ old('clr', $collection?->clr) }}"
                           class="mt-1 w-full border-b border-slate-300 py-1 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                </div>

                <div class="p-3">
                    <label class="block text-xs text-slate-500">SNF</label>
                    <input name="snf" type="number" step="0.1" min="0"
                           value="{{ old('snf', $collection?->snf) }}"
                           class="mt-1 w-full border-b border-slate-300 py-1 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                </div>
            </div>

            <div class="p-3 border-t border-[var(--color-border)]">
                <label class="block text-xs text-slate-500">Rate</label>
                <input name="rate" type="number" step="0.01" min="0"
                       value="{{ old('rate', $collection?->rate) }}"
                       class="mt-1 w-48 border-b border-slate-300 py-1 text-sm focus:border-[var(--color-primary)] focus:outline-none">
            </div>

            <!-- Previous Date Collection -->
            <div class="px-3 py-2.5 border-t border-[var(--color-border)] bg-slate-50/70 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-600">
                <span>Previous Date: <strong id="prev_date_label">{{ now()->subDay()->format('d/m/Y') }}</strong></span>
                <span id="prev_summary_label" class="font-medium text-slate-800">-</span>
            </div>

            <!-- Reject Reason, Bad Cans, Milk Status -->
            <div class="p-3 border-t border-[var(--color-border)] grid grid-cols-1 md:grid-cols-2 gap-4 items-center">
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <label class="w-28 text-xs font-medium text-slate-700">Reject Reason:</label>
                        <select name="reject_reason" class="flex-1 rounded border border-slate-300 bg-white px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                            <option value="">Tap To Select</option>
                            @foreach ($rejectReasons as $rr)
                                <option value="{{ $rr }}" {{ old('reject_reason', $collection?->reject_reason) === $rr ? 'selected' : '' }}>{{ $rr }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-center gap-3">
                        <label class="w-28 text-xs font-medium text-slate-700">Milk Status:</label>
                        <select name="milk_status" class="flex-1 rounded border border-slate-300 bg-white px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                            <option value="Accepted" {{ old('milk_status', $collection?->milk_status ?? 'Accepted') === 'Accepted' ? 'selected' : '' }}>Accepted</option>
                            <option value="Rejected" {{ old('milk_status', $collection?->milk_status) === 'Rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <label class="w-24 text-xs font-medium text-slate-700">Bad Cans:</label>
                    <input name="bad_cans" type="number" min="0" value="{{ old('bad_cans', $collection?->bad_cans ?? 0) }}"
                           class="flex-1 rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-2">
            <button type="reset" class="rounded border border-slate-300 bg-slate-100 px-6 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-200">
                Reset
            </button>
            <button type="submit" class="rounded bg-[var(--color-primary)] px-7 py-1.5 text-sm font-semibold text-white hover:bg-[var(--color-primary-hover)] transition">
                Save
            </button>
        </div>
    </form>
</div>

<script>
    function setShift(val) {
        document.getElementById('shift_input').value = val;
        ['Morning', 'Evening'].forEach(s => {
            const btn = document.getElementById('btn-shift-' + s);
            btn.className = s === val
                ? 'rounded border px-3 py-1.5 text-xs font-medium transition border-[var(--color-primary)] bg-teal-50 text-[var(--color-primary)]'
                : 'rounded border px-3 py-1.5 text-xs font-medium transition border-slate-300 text-slate-600';
        });
    }

    function setMilk(val) {
        document.getElementById('milk_input').value = val;
        ['Cow', 'Buffalo'].forEach(m => {
            const btn = document.getElementById('btn-milk-' + m);
            btn.className = m === val
                ? 'rounded border px-3 py-1.5 text-xs font-medium transition border-[var(--color-primary)] bg-teal-50 text-[var(--color-primary)]'
                : 'rounded border px-3 py-1.5 text-xs font-medium transition border-slate-300 text-slate-600';
        });
    }

    async function lookupFarmer() {
        const code = document.getElementById('farmer_code').value.trim();
        const date = document.getElementById('col_date').value;
        if (!code) return;

        const res = await fetch(`{{ route('collections.lookup-farmer') }}?code=${encodeURIComponent(code)}&date=${encodeURIComponent(date)}`);
        const data = await res.json();
        if (data.found) {
            document.getElementById('farmer_display').textContent = `${data.name}${data.phone ? ' (' + data.phone + ')' : ''}`;
            document.getElementById('farmer_name_input').value = data.name;
            document.getElementById('prev_date_label').textContent = data.prev_date;
            document.getElementById('prev_summary_label').textContent = data.prev_summary;
        } else {
            document.getElementById('farmer_display').textContent = 'Farmer not found';
            document.getElementById('prev_summary_label').textContent = '-';
        }
    }

    document.getElementById('farmer_code')?.addEventListener('blur', lookupFarmer);
</script>
@endsection
