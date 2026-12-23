@extends('layouts.app')

@section('title', 'User Master - Shriraj Dairy')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">User Master</h1>
            <p class="text-sm text-slate-500">Manage employees, centre mappings, roles, and access status.</p>
        </div>
        @if (auth()->user()->hasPermission('users', 'add'))
            <a href="{{ route('users.create') }}"
               class="inline-flex items-center justify-center rounded-xl bg-[#F97316] px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-orange-600 transition">
                + Add User
            </a>
        @endif
    </div>

    <form method="GET" action="{{ route('users.index') }}" class="flex gap-2 max-w-md">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search by name, username, or email..."
               class="flex-1 rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-[#F97316] focus:outline-none">
        <button type="submit" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Search</button>
    </form>

    <div class="bg-white rounded-2xl border border-orange-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-orange-100 text-sm">
                <thead class="bg-orange-50/60 text-left text-xs font-semibold uppercase tracking-wider text-slate-600">
                    <tr>
                        <th class="px-4 py-3.5">User</th>
                        <th class="px-4 py-3.5">Type</th>
                        <th class="px-4 py-3.5">Assigned Centres &amp; Roles</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $u)
                        <tr class="hover:bg-orange-50/30">
                            <td class="px-4 py-3.5">
                                <div class="font-semibold text-slate-900">{{ $u->name }}</div>
                                <div class="text-xs text-slate-500">{{ $u->username }} &bull; {{ $u->email }}</div>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex items-center rounded-full bg-orange-50 px-2.5 py-0.5 text-xs font-medium text-[#F97316]">
                                    {{ ucwords(str_replace('_', ' ', $u->user_type)) }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 space-y-1">
                                @forelse ($u->centreUsers as $cu)
                                    <div class="flex flex-wrap items-center gap-2 text-xs">
                                        <span class="font-medium text-slate-800">{{ $cu->centre?->name }}</span>
                                        <span class="text-slate-400">({{ $cu->role?->name ?? 'No Role' }})</span>
                                        @if ($cu->is_active)
                                            <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-700">Active</span>
                                            @if (auth()->user()->hasPermission('users', 'edit') && (auth()->user()->isMainDairyAdmin() || auth()->user()->activeCentreId() === $cu->centre_id))
                                                <button type="button"
                                                    onclick="openDeactivateModal('{{ route('users.deactivate-centre', [$u, $cu->centre_id]) }}', '{{ $u->name }}', '{{ $cu->centre?->name }}')"
                                                    class="text-red-600 hover:underline font-medium">Deactivate</button>
                                            @endif
                                        @else
                                            <span class="rounded-full bg-red-50 px-2 py-0.5 text-[11px] font-semibold text-red-700" title="Reason: {{ $cu->deactivation_reason }}">Inactive</span>
                                            @if (auth()->user()->hasPermission('users', 'edit') && (auth()->user()->isMainDairyAdmin() || auth()->user()->activeCentreId() === $cu->centre_id))
                                                <form method="POST" action="{{ route('users.reactivate-centre', [$u, $cu->centre_id]) }}" class="inline">
                                                    @csrf
                                                    <button type="submit" class="text-emerald-600 hover:underline font-medium">Reactivate</button>
                                                </form>
                                            @endif
                                        @endif
                                    </div>
                                @empty
                                    <span class="text-xs text-slate-400">No centre assigned</span>
                                @endforelse
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $u->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                                    {{ $u->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-right space-x-2">
                                @if (auth()->user()->hasPermission('users', 'edit'))
                                    <a href="{{ route('users.edit', $u) }}" class="text-xs font-semibold text-[#F97316] hover:underline">Edit</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-500">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="px-4 py-3 border-t border-orange-100">{{ $users->links() }}</div>
        @endif
    </div>
</div>

<!-- Deactivate Centre Access Modal -->
<div id="deactivate-modal" class="fixed inset-0 z-50 hidden bg-slate-900/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
        <h3 class="text-lg font-bold text-slate-900">Confirm Centre Deactivation</h3>
        <p id="deactivate-desc" class="mt-1 text-sm text-slate-600"></p>
        <form id="deactivate-form" method="POST" class="mt-4 space-y-4">
            @csrf
            <div>
                <label for="deactivation_reason" class="block text-sm font-medium text-slate-700">
                    Deactivation Reason <span class="text-red-500">*</span>
                </label>
                <textarea id="deactivation_reason" name="deactivation_reason" rows="3" required
                    placeholder="Enter reason for deactivation..."
                    class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-[#F97316] focus:outline-none"></textarea>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeDeactivateModal()" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600">Cancel</button>
                <button type="submit" class="rounded-xl bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">Confirm Deactivate</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openDeactivateModal(actionUrl, userName, centreName) {
        document.getElementById('deactivate-form').action = actionUrl;
        document.getElementById('deactivate-desc').textContent = `Deactivate ${userName} from ${centreName}? Historical records will be preserved.`;
        document.getElementById('deactivate-modal').classList.remove('hidden');
    }
    function closeDeactivateModal() {
        document.getElementById('deactivate-modal').classList.add('hidden');
    }
</script>
@endpush
@endsection
