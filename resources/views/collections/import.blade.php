@extends('layouts.app')

@section('title', 'Import Collection - Shriraj Dairy')

@section('content')
@php
    $activeCentre = \App\Models\Centre::find(session('active_centre_id')) ?? \App\Models\Centre::first();
@endphp

<div class="space-y-4">
    <div class="flex items-center gap-2 text-sm">
        <a href="{{ route('collections.index') }}" class="inline-flex items-center justify-center h-8 w-8 rounded-full hover:bg-slate-200 text-slate-700 transition">
            &larr;
        </a>
        <h1 class="text-base font-bold text-[var(--color-heading)]">Import Collection</h1>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-4 text-sm">
        <div class="flex flex-wrap items-center gap-4">
            <span>Center : <strong>{{ $activeCentre?->name ?? '-' }}</strong></span>
            <div class="flex items-center gap-2">
                <label class="text-xs font-medium text-slate-600">Select DPU :</label>
                <select class="rounded border border-slate-300 bg-white px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                    <option>MD Excel Format</option>
                </select>
            </div>
        </div>
        <span class="text-xs font-semibold text-[var(--color-heading)]">Download Sample</span>
    </div>

    <div>
        <label class="inline-flex items-center gap-2 rounded bg-[var(--color-primary)] px-4 py-2 text-sm font-semibold text-white cursor-pointer hover:bg-[var(--color-primary-hover)] transition">
            <span>+ Select File</span>
            <input type="file" accept=".xlsx,.xls,.csv" class="hidden">
        </label>
    </div>

    <div class="sd-card overflow-hidden">
        <div class="flex items-center justify-between px-4 py-2.5 border-b border-[var(--color-border)]">
            <span class="text-sm font-semibold text-[var(--color-heading)]">0 Collections</span>
            <input type="text" placeholder="Search" class="w-48 rounded border border-slate-300 bg-white px-3 py-1 text-sm">
        </div>
        <div class="p-8 text-center text-slate-600 text-sm">No Records Found.</div>
    </div>
</div>
@endsection
