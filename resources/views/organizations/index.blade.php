@extends('layouts.app')

@section('title', 'Organization Master - Shriraj Dairy')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Organization Master</h1>
            <p class="text-sm text-slate-500">Single Main Dairy organization configuration.</p>
        </div>
        @if (!$organization && auth()->user()->hasPermission('organizations', 'add'))
            <a href="{{ route('organizations.create') }}"
               class="inline-flex items-center justify-center rounded-xl bg-[#F97316] px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-orange-600 transition">
                + Setup Main Dairy
            </a>
        @elseif ($organization && auth()->user()->hasPermission('organizations', 'edit'))
            <a href="{{ route('organizations.edit', $organization) }}"
               class="inline-flex items-center justify-center rounded-xl bg-[#F97316] px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-orange-600 transition">
                Edit Organization
            </a>
        @endif
    </div>

    @if ($organization)
        <div class="bg-white rounded-2xl border border-orange-100 shadow-sm p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row sm:items-center gap-6 pb-6 border-b border-orange-100">
                @if ($organization->logo_path)
                    <img src="{{ asset('storage/' . $organization->logo_path) }}" alt="Organization Logo"
                         class="h-20 w-20 rounded-2xl object-cover border border-orange-100 shadow-sm">
                @else
                    <div class="h-20 w-20 rounded-2xl bg-orange-50 text-[#F97316] flex items-center justify-center font-bold text-2xl border border-orange-100">
                        SD
                    </div>
                @endif
                <div>
                    <div class="flex items-center gap-2.5">
                        <h2 class="text-xl font-bold text-slate-900">{{ $organization->name }}</h2>
                        <span class="inline-flex items-center rounded-full bg-orange-50 px-2.5 py-0.5 text-xs font-semibold text-[#F97316] ring-1 ring-orange-200">
                            Main Dairy
                        </span>
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $organization->status === 'active' ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-red-50 text-red-700 ring-1 ring-red-200' }}">
                            {{ ucfirst($organization->status) }}
                        </span>
                    </div>
                    <p class="mt-1 text-sm text-slate-500">{{ $organization->email }} &bull; {{ $organization->mobile }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-6 text-sm">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Address</p>
                    <p class="mt-1 text-slate-800">{{ $organization->address_line_1 }}</p>
                    @if ($organization->address_line_2)
                        <p class="text-slate-600">{{ $organization->address_line_2 }}</p>
                    @endif
                    <p class="text-slate-600">{{ $organization->city }}, {{ $organization->state }} - {{ $organization->pin_code }}</p>
                </div>
                <div class="space-y-2">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wider text-slate-400">GST Number</p>
                        <p class="mt-0.5 text-slate-800">{{ $organization->gst_number ?: 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Registration Number</p>
                        <p class="mt-0.5 text-slate-800">{{ $organization->registration_number ?: 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-orange-100 p-10 text-center">
            <p class="text-slate-600">No Main Dairy Organization configured yet.</p>
        </div>
    @endif
</div>
@endsection
