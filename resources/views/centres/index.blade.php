@extends('layouts.app')

@section('title', 'Centre Master - Shriraj Dairy')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Centre Master</h1>
            <p class="text-sm text-slate-500">Manage dairy centres, user limits, and centre admins.</p>
        </div>
        @if (auth()->user()->hasPermission('centres', 'add'))
            <button type="button" onclick="openCentreModal()"
               class="inline-flex items-center justify-center rounded-xl bg-[#F97316] px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-orange-600 transition">
                + Add Centre
            </button>
        @endif
    </div>

    <div class="flex gap-2 max-w-md">
        <input type="text" id="centre-search-input" value="{{ $search }}" placeholder="Search by code, name, or city..."
               class="flex-1 rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
    </div>

    <div class="bg-white rounded-2xl border border-orange-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-orange-100 text-sm">
                <thead class="bg-orange-50/60 text-left text-xs font-semibold text-slate-600">
                    <tr>
                        <th class="px-4 py-3.5">Code</th>
                        <th class="px-4 py-3.5">Centre Name</th>
                        <th class="px-4 py-3.5">Centre Admin</th>
                        <th class="px-4 py-3.5">Users (Active / Limit)</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($centres as $centre)
                        <tr class="hover:bg-orange-50/30 centre-row"
                            data-search="{{ strtolower($centre->centre_code . ' ' . $centre->name . ' ' . ($centre->city ?? '') . ' ' . ($centre->adminUser?->name ?? '')) }}">
                            <td class="px-4 py-3.5 font-mono font-semibold text-[#F97316]">{{ $centre->centre_code }}</td>
                            <td class="px-4 py-3.5 font-medium text-slate-900">{{ $centre->name }}</td>
                            <td class="px-4 py-3.5 text-slate-600">{{ $centre->adminUser?->name ?? 'Unassigned' }}</td>
                            <td class="px-4 py-3.5">
                                <span class="font-semibold text-slate-800">{{ $centre->activeUserCount() }}</span>
                                <span class="text-slate-400">/ {{ $centre->user_limit }}</span>
                                <span class="ml-1 text-xs text-slate-500">({{ $centre->availableSlots() }} left)</span>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $centre->status === 'active' ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-red-50 text-red-700 ring-1 ring-red-200' }}">
                                    {{ ucfirst($centre->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-right">
                                <div class="inline-flex items-center justify-end gap-2">
                                    @if (auth()->user()->hasPermission('centres', 'edit'))
                                        <button type="button" onclick='openCentreModal(@json($centre))' title="Edit"
                                            class="p-1.5 rounded-lg text-slate-500 hover:text-[#F97316] hover:bg-orange-50 transition">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                    @endif
                                    @if (auth()->user()->hasPermission('centres', 'delete'))
                                        <form method="POST" action="{{ route('centres.destroy', $centre) }}" class="inline"
                                              onsubmit="return confirm('Delete this centre?')">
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
                            <td colspan="6" class="px-4 py-8 text-center text-slate-500">No centres found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($centres->hasPages())
            <div class="px-4 py-3 border-t border-orange-100">{{ $centres->links() }}</div>
        @endif
    </div>
</div>

<!-- Add / Edit Centre Modal -->
<div id="centre-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <div class="bg-white rounded-2xl border border-orange-100 shadow-2xl w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-orange-100">
            <h2 id="centre-modal-title" class="text-lg font-bold text-slate-900">Add New Centre</h2>
            <button type="button" onclick="closeCentreModal()" class="p-1 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-orange-50 text-xl leading-none">&times;</button>
        </div>

        <form id="centre-modal-form" method="POST" action="{{ route('centres.store') }}" class="flex-1 overflow-y-auto p-6 space-y-4" data-prevent-double-submit>
            @csrf
            <input type="hidden" name="_method" id="centre-form-method" value="POST" disabled>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="centre_code" class="block text-sm font-medium text-slate-700">Centre Code <span class="text-red-500">*</span></label>
                    <input id="centre_code" name="centre_code" type="text" required value="{{ $suggestedCode }}"
                           class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                </div>

                <div>
                    <label for="centre_name" class="block text-sm font-medium text-slate-700">Centre Name <span class="text-red-500">*</span></label>
                    <input id="centre_name" name="name" type="text" required
                           class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                </div>

                <div>
                    <label for="centre_admin_id" class="block text-sm font-medium text-slate-700">Centre Admin</label>
                    <select id="centre_admin_id" name="admin_user_id"
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                        <option value="">-- Select Admin --</option>
                        @foreach ($admins as $admin)
                            <option value="{{ $admin->id }}">{{ $admin->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="centre_user_limit" class="block text-sm font-medium text-slate-700">Active User Limit <span class="text-red-500">*</span></label>
                    <input id="centre_user_limit" name="user_limit" type="number" min="1" max="10000" required value="10"
                           class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                </div>

                <div>
                    <label for="centre_email" class="block text-sm font-medium text-slate-700">Email</label>
                    <input id="centre_email" name="email" type="email"
                           class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                </div>

                <div>
                    <label for="centre_mobile" class="block text-sm font-medium text-slate-700">10-Digit Mobile</label>
                    <input id="centre_mobile" name="mobile" type="text" pattern="\d{10}" maxlength="10"
                           class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                </div>

                <div>
                    <label for="centre_city" class="block text-sm font-medium text-slate-700">City</label>
                    <input id="centre_city" name="city" type="text"
                           class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                </div>

                <div>
                    <label for="centre_status" class="block text-sm font-medium text-slate-700">Status <span class="text-red-500">*</span></label>
                    <select id="centre_status" name="status" required
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>

            <div class="pt-4 border-t border-orange-100 flex justify-end gap-3">
                <button type="button" onclick="closeCentreModal()" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">Cancel</button>
                <button type="submit" id="centre-modal-submit" class="rounded-xl bg-[#F97316] px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-orange-600 transition">
                    Save Centre
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const centreModal = document.getElementById('centre-modal');
    const centreForm = document.getElementById('centre-modal-form');
    const centreMethod = document.getElementById('centre-form-method');
    const centreTitle = document.getElementById('centre-modal-title');
    const centreSubmit = document.getElementById('centre-modal-submit');

    function openCentreModal(centre = null) {
        centreForm.reset();
        centreForm.dataset.submitted = 'false';
        if (centre) {
            centreTitle.textContent = 'Edit Centre';
            centreSubmit.textContent = 'Update Centre';
            centreForm.action = `/centres/${centre.id}`;
            centreMethod.disabled = false;
            centreMethod.value = 'PUT';
            document.getElementById('centre_code').value = centre.centre_code || '';
            document.getElementById('centre_name').value = centre.name || '';
            document.getElementById('centre_admin_id').value = centre.admin_user_id || '';
            document.getElementById('centre_user_limit').value = centre.user_limit || 10;
            document.getElementById('centre_email').value = centre.email || '';
            document.getElementById('centre_mobile').value = centre.mobile || '';
            document.getElementById('centre_city').value = centre.city || '';
            document.getElementById('centre_status').value = centre.status || 'active';
        } else {
            centreTitle.textContent = 'Add New Centre';
            centreSubmit.textContent = 'Save Centre';
            centreForm.action = "{{ route('centres.store') }}";
            centreMethod.disabled = true;
            document.getElementById('centre_code').value = "{{ $suggestedCode }}";
            document.getElementById('centre_user_limit').value = 10;
            document.getElementById('centre_admin_id').value = '';
            document.getElementById('centre_status').value = 'active';
        }
        document.getElementById('centre_admin_id').dispatchEvent(new Event('change'));
        document.getElementById('centre_status').dispatchEvent(new Event('change'));
        centreModal.classList.remove('hidden');
        centreModal.classList.add('flex');
    }

    function closeCentreModal() {
        centreModal.classList.add('hidden');
        centreModal.classList.remove('flex');
    }

    centreModal?.addEventListener('click', function (e) {
        if (e.target === centreModal) closeCentreModal();
    });

    document.getElementById('centre-search-input')?.addEventListener('input', function () {
        const q = this.value.trim().toLowerCase();
        document.querySelectorAll('.centre-row').forEach(function (row) {
            const text = row.dataset.search || '';
            row.style.display = text.includes(q) ? '' : 'none';
        });
    });
</script>
@endpush
