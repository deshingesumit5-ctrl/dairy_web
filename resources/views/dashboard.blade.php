@extends('layouts.app')

@section('title', 'Dashboard - Shriraj Dairy Management System')

@section('content')
<div class="space-y-6">
    <!-- Welcome Banner -->
    <div class="rounded-2xl bg-gradient-to-r from-[#F97316] to-orange-500 p-6 sm:p-8 text-white shadow-lg shadow-orange-500/20">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="mt-1 text-2xl sm:text-3xl font-bold">Welcome, {{ $user->name }}</h1>
                <p class="mt-1 text-sm text-orange-50">
                    {{ $organization ? $organization->name : 'Main Dairy Organization not yet configured' }}
                </p>
            </div>
            <div class="inline-flex items-center gap-2 self-start sm:self-center rounded-xl bg-white/15 px-4 py-2 text-sm font-medium backdrop-blur-sm">
                <span class="h-2.5 w-2.5 rounded-full bg-emerald-300"></span>
                Active Session
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white rounded-2xl p-5 border border-orange-100 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-400">User Type</p>
            <p class="mt-2 text-lg font-semibold text-slate-900">{{ ucwords(str_replace('_', ' ', $user->user_type)) }}</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-orange-100 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Total Centres</p>
            <p class="mt-2 text-2xl font-bold text-[#F97316]">{{ $centresCount }}</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-orange-100 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Active Users</p>
            <p class="mt-2 text-2xl font-bold text-emerald-600">{{ $activeUsersCount }}</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-orange-100 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Audit Log Entries</p>
            <p class="mt-2 text-2xl font-bold text-slate-800">{{ $auditLogsCount }}</p>
        </div>
    </div>
</div>
@endsection
