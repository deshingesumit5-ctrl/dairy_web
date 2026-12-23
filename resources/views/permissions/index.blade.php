@extends('layouts.app')

@section('title', 'Permission Matrix - Shriraj Dairy')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Permission Matrix</h1>
            <p class="text-sm text-slate-500">Configure module-wise and action-wise permissions per role.</p>
        </div>

        <form method="GET" action="{{ route('permissions.index') }}" class="flex items-center gap-2">
            <select name="role_id" onchange="this.form.submit()" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-[#F97316] focus:outline-none">
                @foreach ($roles as $r)
                    <option value="{{ $r->id }}" {{ $selectedRole?->id === $r->id ? 'selected' : '' }}>
                        {{ $r->name }} ({{ ucfirst($r->level) }})
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    @if ($selectedRole)
        @php
            $assignedIds = $selectedRole->permissions->pluck('id')->all();
        @endphp
        <form method="POST" action="{{ route('permissions.update', $selectedRole) }}" class="bg-white rounded-2xl border border-orange-100 shadow-sm overflow-hidden" data-prevent-double-submit>
            @csrf
            @method('PUT')
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-orange-100 text-sm">
                    <thead class="bg-orange-50/60 text-left text-xs font-semibold uppercase tracking-wider text-slate-600">
                        <tr>
                            <th class="px-4 py-3.5">Module</th>
                            <th class="px-4 py-3.5 text-center">View</th>
                            <th class="px-4 py-3.5 text-center">Add</th>
                            <th class="px-4 py-3.5 text-center">Edit</th>
                            <th class="px-4 py-3.5 text-center">Delete</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($permissions as $module => $perms)
                            <tr class="hover:bg-orange-50/20">
                                <td class="px-4 py-3.5 font-semibold text-slate-900">{{ ucwords(str_replace('_', ' ', $module)) }}</td>
                                @foreach (['view', 'add', 'edit', 'delete'] as $action)
                                    @php $perm = $perms->firstWhere('action', $action); @endphp
                                    <td class="px-4 py-3.5 text-center">
                                        @if ($perm)
                                            <input type="checkbox" name="permissions[]" value="{{ $perm->id }}"
                                                   {{ in_array($perm->id, $assignedIds, true) ? 'checked' : '' }}
                                                   class="h-4 w-4 rounded border-slate-300 text-[#F97316] focus:ring-[#F97316]">
                                        @else
                                            <span class="text-slate-300">&mdash;</span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if (auth()->user()->hasPermission('permissions', 'edit'))
                <div class="px-6 py-4 bg-slate-50 border-t border-orange-100 flex justify-end">
                    <button type="submit" class="rounded-xl bg-[#F97316] px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-orange-600">
                        Save Permissions
                    </button>
                </div>
            @endif
        </form>
    @else
        <div class="bg-white rounded-2xl border border-orange-100 p-8 text-center text-slate-500">No active roles available.</div>
    @endif
</div>
@endsection
