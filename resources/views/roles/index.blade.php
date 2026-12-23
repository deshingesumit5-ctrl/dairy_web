@extends('layouts.app')

@section('title', 'Role Master - Shriraj Dairy')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Role Master</h1>
            <p class="text-sm text-slate-500">Manage Main Dairy and Centre-level custom roles.</p>
        </div>
        @if (auth()->user()->hasPermission('roles', 'add'))
            <button type="button" onclick="openRoleModal()"
               class="inline-flex items-center justify-center rounded-xl bg-[#F97316] px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-orange-600 transition">
                + Add Role
            </button>
        @endif
    </div>

    <div class="flex gap-2 max-w-md">
        <input type="text" id="role-search-input" placeholder="Search by role name, level, or centre..."
               class="flex-1 rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
    </div>

    <div class="bg-white rounded-2xl border border-orange-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-orange-100 text-sm">
                <thead class="bg-orange-50/60 text-left text-xs font-semibold text-slate-600">
                    <tr>
                        <th class="px-4 py-3.5">Role Name</th>
                        <th class="px-4 py-3.5">Level</th>
                        <th class="px-4 py-3.5">Centre</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($roles as $role)
                        <tr class="hover:bg-orange-50/30 role-row"
                            data-search="{{ strtolower($role->name . ' ' . $role->level . ' ' . ($role->centre?->name ?? 'Global')) }}">
                            <td class="px-4 py-3.5 font-semibold text-slate-900">{{ $role->name }}</td>
                            <td class="px-4 py-3.5">{{ ucwords(str_replace('_', ' ', $role->level)) }}</td>
                            <td class="px-4 py-3.5 text-slate-600">{{ $role->centre?->name ?? 'Global / Default' }}</td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $role->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                                    {{ $role->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-right">
                                <div class="inline-flex items-center justify-end gap-2">
                                    @if (auth()->user()->hasPermission('roles', 'edit') && (auth()->user()->isMainDairyAdmin() || $role->centre_id === auth()->user()->activeCentreId()))
                                        <button type="button" onclick='openRoleModal(@json($role))' title="Edit"
                                            class="p-1.5 rounded-lg text-slate-500 hover:text-[#F97316] hover:bg-orange-50 transition">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                    @endif
                                    @if (auth()->user()->hasPermission('roles', 'delete') && (auth()->user()->isMainDairyAdmin() || $role->centre_id === auth()->user()->activeCentreId()))
                                        <form method="POST" action="{{ route('roles.destroy', $role) }}" class="inline"
                                              onsubmit="return confirm('Delete this role?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Delete"
                                                class="p-1.5 rounded-lg text-slate-500 hover:text-red-600 hover:bg-red-50 transition">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">No roles found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($roles->hasPages())
            <div class="px-4 py-3 border-t border-orange-100">{{ $roles->links() }}</div>
        @endif
    </div>
</div>

<!-- Add / Edit Role Modal -->
<div id="role-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <div class="bg-white rounded-2xl border border-orange-100 shadow-2xl w-full max-w-md max-h-[85vh] flex flex-col overflow-hidden">
        <div class="flex items-center justify-between px-5 py-3.5 border-b border-orange-100">
            <h2 id="role-modal-title" class="text-lg font-bold text-slate-900">Add New Role</h2>
            <button type="button" onclick="closeRoleModal()" class="p-1 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-orange-50 text-xl leading-none">&times;</button>
        </div>

        <form id="role-modal-form" method="POST" action="{{ route('roles.store') }}" class="flex-1 min-h-0 overflow-y-auto p-5 space-y-3.5" data-prevent-double-submit>
            @csrf
            <input type="hidden" name="_method" id="role-form-method" value="POST" disabled>

            <div>
                <label for="role_name" class="block text-sm font-medium text-slate-700">Role Name <span class="text-red-500">*</span></label>
                <input id="role_name" name="name" type="text" required
                       class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
            </div>

            <div>
                <label for="role_level" class="block text-sm font-medium text-slate-700">Level <span class="text-red-500">*</span></label>
                <select id="role_level" name="level" required
                        class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                    @if (auth()->user()->isMainDairyAdmin())
                        <option value="main_dairy">Main Dairy</option>
                    @endif
                    <option value="centre">Centre</option>
                </select>
            </div>

            <div>
                <label for="role_centre_id" class="block text-sm font-medium text-slate-700">Centre (optional for Main Dairy)</label>
                <select id="role_centre_id" name="centre_id"
                        class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                    <option value="">Global / Default</option>
                    @foreach ($centres as $centre)
                        <option value="{{ $centre->id }}">{{ $centre->name }} ({{ $centre->centre_code }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="role_is_active" class="block text-sm font-medium text-slate-700">Status <span class="text-red-500">*</span></label>
                <select id="role_is_active" name="is_active" required
                        class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>

            <div class="pt-4 border-t border-orange-100 flex justify-end gap-3">
                <button type="button" onclick="closeRoleModal()" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">Cancel</button>
                <button type="submit" id="role-modal-submit" class="rounded-xl bg-[#F97316] px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-orange-600 transition">
                    Save Role
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const roleModal = document.getElementById('role-modal');
    const roleForm = document.getElementById('role-modal-form');
    const roleMethod = document.getElementById('role-form-method');
    const roleTitle = document.getElementById('role-modal-title');
    const roleSubmit = document.getElementById('role-modal-submit');

    function openRoleModal(role = null) {
        roleForm.reset();
        roleForm.dataset.submitted = 'false';
        if (role) {
            roleTitle.textContent = 'Edit Role';
            roleSubmit.textContent = 'Update Role';
            roleForm.action = `/roles/${role.id}`;
            roleMethod.disabled = false;
            roleMethod.value = 'PUT';
            document.getElementById('role_name').value = role.name || '';
            document.getElementById('role_level').value = role.level || 'centre';
            document.getElementById('role_centre_id').value = role.centre_id || '';
            document.getElementById('role_is_active').value = role.is_active ? '1' : '0';
        } else {
            roleTitle.textContent = 'Add New Role';
            roleSubmit.textContent = 'Save Role';
            roleForm.action = "{{ route('roles.store') }}";
            roleMethod.disabled = true;
            document.getElementById('role_is_active').value = '1';
        }
        document.getElementById('role_level').dispatchEvent(new Event('change'));
        document.getElementById('role_centre_id').dispatchEvent(new Event('change'));
        document.getElementById('role_is_active').dispatchEvent(new Event('change'));
        roleModal.classList.remove('hidden');
        roleModal.classList.add('flex');
    }

    function closeRoleModal() {
        roleModal.classList.add('hidden');
        roleModal.classList.remove('flex');
    }

    roleModal?.addEventListener('click', function (e) {
        if (e.target === roleModal) closeRoleModal();
    });

    document.getElementById('role-search-input')?.addEventListener('input', function () {
        const q = this.value.trim().toLowerCase();
        document.querySelectorAll('.role-row').forEach(function (row) {
            const text = row.dataset.search || '';
            row.style.display = text.includes(q) ? '' : 'none';
        });
    });
</script>
@endpush
