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
            <button type="button" onclick="openUserModal()"
               class="inline-flex items-center justify-center rounded-xl bg-[#F97316] px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-orange-600 transition">
                + Add User
            </button>
        @endif
    </div>

    @if ($errors->any())
        <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
            <p class="font-semibold mb-1">Please fix the following errors:</p>
            <ul class="list-disc list-inside space-y-0.5 text-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="flex gap-2 max-w-md">
        <input type="text" id="user-search-input" value="{{ $search }}" placeholder="Search by name, username, or email..."
               class="flex-1 rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
    </div>

    <div class="bg-white rounded-2xl border border-orange-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-orange-100 text-sm">
                <thead class="bg-orange-50/60 text-left text-xs font-semibold text-slate-600">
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
                        <tr class="hover:bg-orange-50/30 user-row"
                            data-search="{{ strtolower($u->name . ' ' . $u->username . ' ' . $u->email . ' ' . $u->user_type) }}">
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
                            <td class="px-4 py-3.5 text-right">
                                <div class="inline-flex items-center justify-end gap-2">
                                    @if (auth()->user()->hasPermission('users', 'edit'))
                                        <button type="button" onclick='openUserModal(@json($u))' title="Edit"
                                            class="p-1.5 rounded-lg text-slate-500 hover:text-[#F97316] hover:bg-orange-50 transition">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                    @endif
                                    @if (auth()->user()->hasPermission('users', 'delete') && $u->id !== auth()->id())
                                        <form method="POST" action="{{ route('users.destroy', $u) }}" class="inline"
                                              onsubmit="return confirm('Delete this user?')">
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

<!-- Add / Edit User Modal -->
<div id="user-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <div class="bg-white rounded-2xl border border-orange-100 shadow-2xl w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-orange-100">
            <h2 id="user-modal-title" class="text-lg font-bold text-slate-900">Add New User</h2>
            <button type="button" onclick="closeUserModal()" class="p-1 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-orange-50 text-xl leading-none">&times;</button>
        </div>

        <form id="user-modal-form" method="POST" action="{{ route('users.store') }}" autocomplete="off"
              class="flex-1 overflow-y-auto p-6 space-y-4" data-prevent-double-submit>
            @csrf
            <input type="hidden" name="_method" id="user-form-method" value="POST" disabled>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="user_name" class="block text-sm font-medium text-slate-700">Full Name <span class="text-red-500">*</span></label>
                    <input id="user_name" name="name" type="text" required
                           class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                </div>

                <div>
                    <label for="user_username" class="block text-sm font-medium text-slate-700">Username <span class="text-red-500">*</span></label>
                    <input id="user_username" name="username" type="text" required autocomplete="off" readonly onfocus="this.removeAttribute('readonly');"
                           class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                </div>

                <div>
                    <label for="user_email" class="block text-sm font-medium text-slate-700">Email <span class="text-red-500">*</span></label>
                    <input id="user_email" name="email" type="email" required autocomplete="off"
                           class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                </div>

                <div>
                    <label for="user_type" class="block text-sm font-medium text-slate-700">User Type <span class="text-red-500">*</span></label>
                    <select id="user_type" name="user_type" required
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                        @if (auth()->user()->isMainDairyAdmin())
                            <option value="main_dairy_admin">Main Dairy Admin</option>
                            <option value="centre_admin">Centre Admin</option>
                        @endif
                        <option value="employee">Employee</option>
                    </select>
                </div>

                <div id="user-password-wrapper">
                    <label for="user_password" class="block text-sm font-medium text-slate-700">Password <span class="text-red-500">*</span></label>
                    <input id="user_password" name="password" type="password" autocomplete="new-password" readonly onfocus="this.removeAttribute('readonly');"
                           class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                </div>

                <div>
                    <label for="user_is_active" class="block text-sm font-medium text-slate-700">Account Status <span class="text-red-500">*</span></label>
                    <select id="user_is_active" name="is_active" required
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>
            </div>

            <div class="pt-3 border-t border-orange-100">
                <h3 class="text-sm font-semibold text-slate-900">Centre &amp; Role Mapping</h3>
                <p class="text-xs text-slate-500 mb-3">Assign this user to one or more Centres with a specific role per Centre.</p>

                <div class="space-y-2.5">
                    @foreach ($centres as $centre)
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 rounded-xl border border-orange-100 bg-orange-50/30 p-3">
                            <label class="inline-flex items-center gap-2.5 cursor-pointer">
                                <input type="checkbox" name="centres[]" value="{{ $centre->id }}"
                                       class="user-centre-checkbox h-4 w-4 rounded border-slate-300 text-[#F97316] focus:ring-[#F97316]">
                                <span class="text-sm font-medium text-slate-800">{{ $centre->name }}</span>
                                <span class="text-xs text-slate-500">({{ $centre->centre_code }} &bull; {{ $centre->availableSlots() }} slots left)</span>
                            </label>

                            <select name="centre_roles[{{ $centre->id }}]"
                                    class="user-centre-role rounded-xl border border-slate-300 bg-white px-3 py-1.5 text-xs focus:border-[#F97316] focus:outline-none sm:w-52">
                                <option value="">-- Select Role --</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="pt-4 border-t border-orange-100 flex justify-end gap-3">
                <button type="button" onclick="closeUserModal()" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">Cancel</button>
                <button type="submit" id="user-modal-submit" class="rounded-xl bg-[#F97316] px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-orange-600 transition">
                    Save User
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Deactivate User Modal -->
<div id="deactivate-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <div class="bg-white rounded-2xl border border-orange-100 shadow-xl max-w-md w-full p-6 space-y-4">
        <h3 class="text-lg font-bold text-slate-900">Deactivate User from Centre</h3>
        <p class="text-sm text-slate-600" id="deactivate-modal-desc"></p>
        <form id="deactivate-modal-form" method="POST" class="space-y-4" data-prevent-double-submit>
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700">Reason for deactivation <span class="text-red-500">*</span></label>
                <textarea name="reason" rows="3" required minlength="3"
                          class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-[#F97316] focus:outline-none"
                          placeholder="e.g., Resigned / Transferred to another centre"></textarea>
            </div>
            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeDeactivateModal()" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Cancel</button>
                <button type="submit" class="rounded-xl bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">Deactivate</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const userModal = document.getElementById('user-modal');
    const userForm = document.getElementById('user-modal-form');
    const userMethod = document.getElementById('user-form-method');
    const userTitle = document.getElementById('user-modal-title');
    const userSubmit = document.getElementById('user-modal-submit');
    const userPwdWrapper = document.getElementById('user-password-wrapper');
    const userPwdInput = document.getElementById('user_password');

    function openUserModal(u = null) {
        userForm.reset();
        userForm.dataset.submitted = 'false';
        document.querySelectorAll('.user-centre-checkbox').forEach(cb => cb.checked = false);
        document.querySelectorAll('.user-centre-role').forEach(sel => {
            sel.value = '';
            sel.dispatchEvent(new Event('change'));
        });

        if (u) {
            userTitle.textContent = 'Edit User';
            userSubmit.textContent = 'Update User';
            userForm.action = `/users/${u.id}`;
            userMethod.disabled = false;
            userMethod.value = 'PUT';
            userPwdWrapper.classList.add('hidden');
            userPwdInput.required = false;

            document.getElementById('user_name').value = u.name || '';
            document.getElementById('user_username').value = u.username || '';
            document.getElementById('user_email').value = u.email || '';
            document.getElementById('user_type').value = u.user_type || 'employee';
            document.getElementById('user_is_active').value = u.is_active ? '1' : '0';

            if (Array.isArray(u.centre_users)) {
                u.centre_users.forEach(cu => {
                    const cb = document.querySelector(`.user-centre-checkbox[value="${cu.centre_id}"]`);
                    if (cb) cb.checked = true;
                    const sel = document.querySelector(`select[name="centre_roles[${cu.centre_id}]"]`);
                    if (sel) {
                        sel.value = cu.role_id || '';
                        sel.dispatchEvent(new Event('change'));
                    }
                });
            }
        } else {
            userTitle.textContent = 'Add New User';
            userSubmit.textContent = 'Save User';
            userForm.action = "{{ route('users.store') }}";
            userMethod.disabled = true;
            userPwdWrapper.classList.remove('hidden');
            userPwdInput.required = true;
            document.getElementById('user_username').value = '';
            document.getElementById('user_password').value = '';
            document.getElementById('user_type').value = 'employee';
            document.getElementById('user_is_active').value = '1';
        }
        document.getElementById('user_type').dispatchEvent(new Event('change'));
        document.getElementById('user_is_active').dispatchEvent(new Event('change'));
        userModal.classList.remove('hidden');
        userModal.classList.add('flex');
    }

    function closeUserModal() {
        userModal.classList.add('hidden');
        userModal.classList.remove('flex');
    }

    userModal?.addEventListener('click', function (e) {
        if (e.target === userModal) closeUserModal();
    });

    function openDeactivateModal(actionUrl, userName, centreName) {
        document.getElementById('deactivate-modal-form').action = actionUrl;
        document.getElementById('deactivate-modal-desc').textContent = `Provide a reason to deactivate ${userName} from ${centreName}.`;
        const modal = document.getElementById('deactivate-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
    function closeDeactivateModal() {
        const modal = document.getElementById('deactivate-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.getElementById('user-search-input')?.addEventListener('input', function () {
        const q = this.value.trim().toLowerCase();
        document.querySelectorAll('.user-row').forEach(function (row) {
            const text = row.dataset.search || '';
            row.style.display = text.includes(q) ? '' : 'none';
        });
    });
</script>
@endpush
