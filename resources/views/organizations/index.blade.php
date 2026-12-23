@extends('layouts.app')

@section('title', 'Organization Master - Shriraj Dairy')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Organization Master</h1>
            <p class="text-sm text-slate-500">Manage dairy organizations and their configuration.</p>
        </div>
        @if (auth()->user()->hasPermission('organizations', 'add'))
            <button type="button" onclick="openOrgModal()"
               class="inline-flex items-center justify-center rounded-xl bg-[#F97316] px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-orange-600 transition">
                + Add Organization
            </button>
        @endif
    </div>

    <div class="flex flex-col sm:flex-row gap-3">
        <input type="text" id="org-search-input" value="{{ request('search') }}"
               placeholder="Search by name, email, mobile, or city..."
               class="w-full sm:max-w-sm rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
    </div>

    <div class="bg-white rounded-2xl border border-orange-100 shadow-sm overflow-x-auto">
        <table class="min-w-full divide-y divide-orange-100 text-sm" id="organizations-table">
            <thead class="bg-orange-50/70 text-left text-xs font-semibold text-slate-600">
                <tr>
                    <th class="px-5 py-3.5">Organization Name</th>
                    <th class="px-5 py-3.5">Email</th>
                    <th class="px-5 py-3.5">Mobile</th>
                    <th class="px-5 py-3.5">City</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-orange-50">
                @forelse ($organizations as $org)
                    <tr class="hover:bg-orange-50/30 org-row"
                        data-search="{{ strtolower($org->name . ' ' . $org->email . ' ' . $org->mobile . ' ' . $org->city) }}">
                        <td class="px-5 py-3.5 font-semibold text-slate-900">
                            <div class="flex items-center gap-3">
                                @if ($org->logo_path)
                                    <img src="{{ asset('storage/' . $org->logo_path) }}" alt="Logo"
                                         class="h-8 w-8 rounded-lg object-cover border border-orange-100">
                                @else
                                    <div class="h-8 w-8 rounded-lg bg-orange-50 text-[#F97316] flex items-center justify-center font-bold text-xs border border-orange-100">
                                        {{ strtoupper(substr($org->name, 0, 2)) }}
                                    </div>
                                @endif
                                <span>{{ $org->name }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $org->email }}</td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $org->mobile }}</td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $org->city }}</td>
                        <td class="px-5 py-3.5">
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $org->status === 'active' ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-red-50 text-red-700 ring-1 ring-red-200' }}">
                                {{ ucfirst($org->status) }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <div class="inline-flex items-center justify-end gap-2">
                                @if (auth()->user()->hasPermission('organizations', 'edit'))
                                    <button type="button"
                                        onclick='openOrgModal(@json($org))'
                                        title="Edit"
                                        class="p-1.5 rounded-lg text-slate-500 hover:text-[#F97316] hover:bg-orange-50 transition">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>
                                @endif
                                @if (auth()->user()->hasPermission('organizations', 'delete'))
                                    <form method="POST" action="{{ route('organizations.destroy', $org) }}" class="inline"
                                          onsubmit="return confirm('Delete this organization?')">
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
                        <td colspan="6" class="px-5 py-10 text-center text-slate-500">No organizations found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Add / Edit Organization Modal -->
<div id="org-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl border border-orange-100 shadow-2xl w-full max-w-xl max-h-[85vh] flex flex-col overflow-hidden my-auto">
        <div class="flex items-center justify-between px-5 py-3.5 border-b border-orange-100 shrink-0">
            <h2 id="org-modal-title" class="text-lg font-bold text-slate-900">Add Organization</h2>
            <button type="button" onclick="closeOrgModal()" class="p-1 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-orange-50 text-xl leading-none">&times;</button>
        </div>

        <form id="org-modal-form" method="POST" action="{{ route('organizations.store') }}" enctype="multipart/form-data"
              class="flex-1 min-h-0 overflow-y-auto p-5 space-y-3" data-prevent-double-submit>
            @csrf
            <input type="hidden" name="_method" id="org-form-method" value="POST" disabled>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label for="org_name" class="block text-sm font-medium text-slate-700">Organization Name <span class="text-red-500">*</span></label>
                    <input id="org_name" name="name" type="text" required
                           class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                </div>

                <div>
                    <label for="org_email" class="block text-sm font-medium text-slate-700">Email <span class="text-red-500">*</span></label>
                    <input id="org_email" name="email" type="email" required
                           class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                </div>

                <div>
                    <label for="org_mobile" class="block text-sm font-medium text-slate-700">10-Digit Mobile <span class="text-red-500">*</span></label>
                    <input id="org_mobile" name="mobile" type="text" pattern="\d{10}" maxlength="10" required
                           class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                </div>

                <div class="sm:col-span-2">
                    <label for="org_address_line_1" class="block text-sm font-medium text-slate-700">Address Line 1 <span class="text-red-500">*</span></label>
                    <input id="org_address_line_1" name="address_line_1" type="text" required
                           class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                </div>

                <div class="sm:col-span-2">
                    <label for="org_address_line_2" class="block text-sm font-medium text-slate-700">Address Line 2</label>
                    <input id="org_address_line_2" name="address_line_2" type="text"
                           class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                </div>

                <div>
                    <label for="org_city" class="block text-sm font-medium text-slate-700">City <span class="text-red-500">*</span></label>
                    <input id="org_city" name="city" type="text" required
                           class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                </div>

                <div>
                    <label for="org_state" class="block text-sm font-medium text-slate-700">State <span class="text-red-500">*</span></label>
                    <input id="org_state" name="state" type="text" required
                           class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                </div>

                <div>
                    <label for="org_pin_code" class="block text-sm font-medium text-slate-700">6-Digit PIN Code <span class="text-red-500">*</span></label>
                    <input id="org_pin_code" name="pin_code" type="text" pattern="\d{6}" maxlength="6" required
                           class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                </div>

                <div>
                    <label for="org_status" class="block text-sm font-medium text-slate-700">Status <span class="text-red-500">*</span></label>
                    <select id="org_status" name="status" required
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

                <div>
                    <label for="org_gst_number" class="block text-sm font-medium text-slate-700">GST Number</label>
                    <input id="org_gst_number" name="gst_number" type="text"
                           class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                </div>

                <div>
                    <label for="org_registration_number" class="block text-sm font-medium text-slate-700">Registration Number</label>
                    <input id="org_registration_number" name="registration_number" type="text"
                           class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                </div>

                <div class="sm:col-span-2">
                    <label for="org_logo" class="block text-sm font-medium text-slate-700">Logo (PNG/JPG/WEBP, max 2MB)</label>
                    <input id="org_logo" name="logo" type="file" accept="image/png,image/jpeg,image/webp"
                           class="mt-1.5 block w-full text-sm text-slate-600 file:mr-4 file:rounded-xl file:border-0 file:bg-orange-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-[#F97316] hover:file:bg-orange-100">
                </div>
            </div>

            <div class="pt-4 border-t border-orange-100 flex justify-end gap-3">
                <button type="button" onclick="closeOrgModal()" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">Cancel</button>
                <button type="submit" id="org-modal-submit" class="rounded-xl bg-[#F97316] px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-orange-600 transition">
                    Save Organization
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const orgModal = document.getElementById('org-modal');
    const orgForm = document.getElementById('org-modal-form');
    const orgMethod = document.getElementById('org-form-method');
    const orgTitle = document.getElementById('org-modal-title');
    const orgSubmit = document.getElementById('org-modal-submit');

    function openOrgModal(org = null) {
        orgForm.reset();
        orgForm.dataset.submitted = 'false';
        if (org) {
            orgTitle.textContent = 'Edit Organization';
            orgSubmit.textContent = 'Update Organization';
            orgForm.action = `/organizations/${org.id}`;
            orgMethod.disabled = false;
            orgMethod.value = 'PUT';
            document.getElementById('org_name').value = org.name || '';
            document.getElementById('org_email').value = org.email || '';
            document.getElementById('org_mobile').value = org.mobile || '';
            document.getElementById('org_address_line_1').value = org.address_line_1 || '';
            document.getElementById('org_address_line_2').value = org.address_line_2 || '';
            document.getElementById('org_city').value = org.city || '';
            document.getElementById('org_state').value = org.state || '';
            document.getElementById('org_pin_code').value = org.pin_code || '';
            document.getElementById('org_status').value = org.status || 'active';
            document.getElementById('org_gst_number').value = org.gst_number || '';
            document.getElementById('org_registration_number').value = org.registration_number || '';
        } else {
            orgTitle.textContent = 'Add Organization';
            orgSubmit.textContent = 'Save Organization';
            orgForm.action = "{{ route('organizations.store') }}";
            orgMethod.disabled = true;
            document.getElementById('org_status').value = 'active';
        }
        orgModal.classList.remove('hidden');
        orgModal.classList.add('flex');
    }

    function closeOrgModal() {
        orgModal.classList.add('hidden');
        orgModal.classList.remove('flex');
    }

    orgModal?.addEventListener('click', function (e) {
        if (e.target === orgModal) closeOrgModal();
    });

    document.getElementById('org-search-input')?.addEventListener('input', function () {
        const q = this.value.trim().toLowerCase();
        document.querySelectorAll('.org-row').forEach(function (row) {
            const text = row.dataset.search || '';
            row.style.display = text.includes(q) ? '' : 'none';
        });
    });
</script>
@endpush
