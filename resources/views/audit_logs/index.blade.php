@extends('layouts.app')

@section('title', 'Audit Log - Shriraj Dairy')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Audit Log</h1>
        <p class="text-sm text-slate-500">Immutable activity history across users and centres.</p>
    </div>

    <form method="GET" action="{{ route('audit-logs.index') }}" class="flex flex-wrap gap-3">
        <select name="module" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm">
            <option value="">All Modules</option>
            @foreach ($modules as $m)
                <option value="{{ $m }}" {{ $module === $m ? 'selected' : '' }}>{{ ucwords(str_replace('_', ' ', $m)) }}</option>
            @endforeach
        </select>
        <input type="text" name="action" value="{{ $action }}" placeholder="Action..." class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm">
        <button type="submit" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-medium text-white">Filter</button>
    </form>

    <div class="bg-white rounded-2xl border border-orange-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-orange-100 text-sm">
                <thead class="bg-orange-50/60 text-left text-xs font-semibold uppercase tracking-wider text-slate-600">
                    <tr>
                        <th class="px-4 py-3.5">Date &amp; Time</th>
                        <th class="px-4 py-3.5">User</th>
                        <th class="px-4 py-3.5">Centre</th>
                        <th class="px-4 py-3.5">Module</th>
                        <th class="px-4 py-3.5">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($logs as $log)
                        <tr class="hover:bg-orange-50/20">
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $log->created_at?->format('Y-m-d H:i:s') }}</td>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $log->user?->name ?? 'System' }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $log->centre?->name ?? 'Global' }}</td>
                            <td class="px-4 py-3 font-mono text-xs text-[#F97316]">{{ $log->module }}</td>
                            <td class="px-4 py-3 text-slate-800">{{ $log->action }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">No audit logs recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($logs->hasPages())
            <div class="px-4 py-3 border-t border-orange-100">{{ $logs->links() }}</div>
        @endif
    </div>
</div>
@endsection
