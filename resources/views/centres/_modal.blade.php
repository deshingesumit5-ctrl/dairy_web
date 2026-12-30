<!-- Add / Edit Center Modal -->
<div id="centre-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <div class="bg-white rounded-lg border border-[var(--color-border)] shadow-2xl w-full max-w-3xl max-h-[90vh] flex flex-col overflow-hidden">
        <div class="flex items-center justify-between px-5 py-3.5 bg-[var(--color-modal-header)] border-b border-[var(--color-border)]">
            <h2 id="centre-modal-title" class="text-base font-bold text-slate-800">Add New Center</h2>
            <button type="button" onclick="closeCentreModal()" class="p-1 rounded text-slate-600 hover:text-slate-900 text-xl leading-none">&times;</button>
        </div>

        <form id="centre-modal-form" method="POST" action="{{ route('centres.store') }}" class="flex-1 overflow-y-auto p-5 space-y-5" data-prevent-double-submit>
            @csrf
            <input type="hidden" name="_method" id="centre-form-method" value="POST" disabled>

            <!-- Center Information -->
            <div>
                <h3 class="text-sm font-semibold text-[var(--color-heading)] mb-3">Center Information</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3">
                    <div>
                        <label for="m_name_marathi" class="block text-xs font-medium text-slate-700">Center Name (mother tongue) <span class="text-red-500">*</span></label>
                        <input id="m_name_marathi" name="name_marathi" type="text" required data-req="1"
                               class="mt-1 block w-full rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                    </div>

                    <div>
                        <label for="m_name" class="block text-xs font-medium text-slate-700">Name (English) <span class="text-red-500">*</span></label>
                        <input id="m_name" name="name" type="text" required data-req="1"
                               class="mt-1 block w-full rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                    </div>

                    <div>
                        <label for="m_village" class="block text-xs font-medium text-slate-700">Village <span class="text-red-500">*</span></label>
                        <input id="m_village" name="village" type="text" required data-req="1"
                               class="mt-1 block w-full rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                    </div>

                    <div>
                        <label for="m_taluka" class="block text-xs font-medium text-slate-700">Taluka <span class="text-red-500">*</span></label>
                        <input id="m_taluka" name="taluka" type="text" required data-req="1"
                               class="mt-1 block w-full rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                    </div>

                    <div>
                        <label for="m_district" class="block text-xs font-medium text-slate-700">District <span class="text-red-500">*</span></label>
                        <input id="m_district" name="district" type="text" required data-req="1"
                               class="mt-1 block w-full rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                    </div>

                    <div>
                        <label for="m_state" class="block text-xs font-medium text-slate-700">State <span class="text-red-500">*</span></label>
                        <select id="m_state" name="state" required data-req="1"
                                class="mt-1 block w-full rounded border border-slate-300 px-3 py-1.5 text-sm bg-white focus:border-[var(--color-primary)] focus:outline-none">
                            <option value="">Click to select</option>
                            @foreach (config('dairy.states') as $st)
                                <option value="{{ $st }}">{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="m_centre_code" class="block text-xs font-medium text-slate-700">Center Code</label>
                        <input id="m_centre_code" name="centre_code" type="text" placeholder="Auto (e.g. {{ $suggestedCode ?? 'CTR-001' }})"
                               class="mt-1 block w-full rounded border border-slate-300 px-3 py-1.5 text-sm uppercase focus:border-[var(--color-primary)] focus:outline-none">
                    </div>
                </div>
            </div>

            <!-- Additional Information -->
            <div>
                <h3 class="text-sm font-semibold text-[var(--color-heading)] mb-3">Additional Information</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3">
                    <div>
                        <label for="m_chilling_center_id" class="block text-xs font-medium text-slate-700">Chilling Center</label>
                        <select id="m_chilling_center_id" name="chilling_center_id"
                                class="mt-1 block w-full rounded border border-slate-300 px-3 py-1.5 text-sm bg-white focus:border-[var(--color-primary)] focus:outline-none">
                            <option value="">Click to select</option>
                            @foreach ($chillingCenters as $cc)
                                <option value="{{ $cc->id }}">{{ $cc->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="m_vehicle_route_id" class="block text-xs font-medium text-slate-700">Vehicle Route</label>
                        <select id="m_vehicle_route_id" name="vehicle_route_id"
                                class="mt-1 block w-full rounded border border-slate-300 px-3 py-1.5 text-sm bg-white focus:border-[var(--color-primary)] focus:outline-none">
                            <option value="">Click to select</option>
                            @foreach ($vehicleRoutes as $vr)
                                <option value="{{ $vr->id }}">{{ $vr->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="m_block_id" class="block text-xs font-medium text-slate-700">Block</label>
                        <select id="m_block_id" name="block_id"
                                class="mt-1 block w-full rounded border border-slate-300 px-3 py-1.5 text-sm bg-white focus:border-[var(--color-primary)] focus:outline-none">
                            <option value="">Click to select</option>
                            @foreach ($blocks as $blk)
                                <option value="{{ $blk->id }}">{{ $blk->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Center Settings -->
            <div>
                <h3 class="text-sm font-semibold text-[var(--color-heading)] mb-3">Center Settings</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3">
                    <div>
                        <label for="m_collection_type" class="block text-xs font-medium text-slate-700">Collection Type <span class="text-red-500">*</span></label>
                        <select id="m_collection_type" name="collection_type" required data-req="1"
                                class="mt-1 block w-full rounded border border-slate-300 px-3 py-1.5 text-sm bg-white focus:border-[var(--color-primary)] focus:outline-none">
                            <option value="">Click to select</option>
                            @foreach (config('dairy.collection_types') as $ct)
                                <option value="{{ $ct }}">{{ $ct }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="m_milk_type" class="block text-xs font-medium text-slate-700">Milk Type <span class="text-red-500">*</span></label>
                        <select id="m_milk_type" name="milk_type" required data-req="1"
                                class="mt-1 block w-full rounded border border-slate-300 px-3 py-1.5 text-sm bg-white focus:border-[var(--color-primary)] focus:outline-none">
                            <option value="">Click to select</option>
                            @foreach (config('dairy.milk_types') as $mt)
                                <option value="{{ $mt }}">{{ $mt }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="m_collection_shift" class="block text-xs font-medium text-slate-700">Collection Shift <span class="text-red-500">*</span></label>
                        <select id="m_collection_shift" name="collection_shift" required data-req="1"
                                class="mt-1 block w-full rounded border border-slate-300 px-3 py-1.5 text-sm bg-white focus:border-[var(--color-primary)] focus:outline-none">
                            <option value="">Click to select</option>
                            @foreach (config('dairy.collection_shifts') as $cs)
                                <option value="{{ $cs }}">{{ $cs }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="m_payment_period" class="block text-xs font-medium text-slate-700">Payment Period <span class="text-red-500">*</span></label>
                        <select id="m_payment_period" name="payment_period" required data-req="1"
                                class="mt-1 block w-full rounded border border-slate-300 px-3 py-1.5 text-sm bg-white focus:border-[var(--color-primary)] focus:outline-none">
                            <option value="">Click to select</option>
                            @foreach (config('dairy.payment_periods') as $pp)
                                <option value="{{ $pp }}">{{ $pp }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Administration -->
            <div>
                <h3 class="text-sm font-semibold text-[var(--color-heading)] mb-3">Administration</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-x-4 gap-y-3">
                    <div>
                        <label for="m_admin_user_id" class="block text-xs font-medium text-slate-700">Centre Admin</label>
                        <select id="m_admin_user_id" name="admin_user_id"
                                class="mt-1 block w-full rounded border border-slate-300 px-3 py-1.5 text-sm bg-white focus:border-[var(--color-primary)] focus:outline-none">
                            <option value="">-- Select Admin --</option>
                            @foreach ($admins as $admin)
                                <option value="{{ $admin->id }}">{{ $admin->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="m_user_limit" class="block text-xs font-medium text-slate-700">User Limit <span class="text-red-500">*</span></label>
                        <input id="m_user_limit" name="user_limit" type="number" min="1" max="10000" required data-req="1" value="10"
                               {{ !auth()->user()->isMainDairyAdmin() ? 'readonly' : '' }}
                               class="mt-1 block w-full rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none {{ !auth()->user()->isMainDairyAdmin() ? 'bg-slate-100' : '' }}">
                    </div>

                    <div>
                        <label for="m_status" class="block text-xs font-medium text-slate-700">Status <span class="text-red-500">*</span></label>
                        <select id="m_status" name="status" required data-req="1"
                                class="mt-1 block w-full rounded border border-slate-300 px-3 py-1.5 text-sm bg-white focus:border-[var(--color-primary)] focus:outline-none">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="pt-3 border-t border-[var(--color-border)] flex justify-end gap-3">
                <button type="button" onclick="resetCentreModal()"
                        class="rounded border border-slate-300 bg-slate-100 px-5 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-200">
                    Reset
                </button>
                <button type="submit" id="centre-save-btn" disabled
                        class="rounded bg-[var(--color-primary)] px-6 py-1.5 text-sm font-semibold text-white hover:bg-[var(--color-primary-hover)] disabled:opacity-50 disabled:cursor-not-allowed transition">
                    Save
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const centreModal = document.getElementById('centre-modal');
    const centreForm = document.getElementById('centre-modal-form');
    const centreMethod = document.getElementById('centre-form-method');
    const centreTitle = document.getElementById('centre-modal-title');
    const centreSaveBtn = document.getElementById('centre-save-btn');
    const storeUrl = @json(route('centres.store'));

    function checkCentreFormValidity() {
        if (!centreForm || !centreSaveBtn) return;
        const reqFields = centreForm.querySelectorAll('[data-req="1"]');
        let valid = true;
        reqFields.forEach(el => {
            if (!String(el.value || '').trim()) {
                valid = false;
            }
        });
        centreSaveBtn.disabled = !valid;
    }

    centreForm?.querySelectorAll('[data-req="1"]').forEach(el => {
        el.addEventListener('input', checkCentreFormValidity);
        el.addEventListener('change', checkCentreFormValidity);
    });

    function resetCentreModal() {
        centreForm.reset();
        document.getElementById('m_user_limit').value = 10;
        document.getElementById('m_status').value = 'active';
        checkCentreFormValidity();
    }

    function openCentreModal(centre = null) {
        centreForm.reset();
        if (centre) {
            centreTitle.textContent = 'Edit Center';
            centreForm.action = `/centres/${centre.id}`;
            centreMethod.disabled = false;
            centreMethod.value = 'PUT';

            document.getElementById('m_name_marathi').value = centre.name_marathi || '';
            document.getElementById('m_name').value = centre.name || '';
            document.getElementById('m_village').value = centre.village || '';
            document.getElementById('m_taluka').value = centre.taluka || '';
            document.getElementById('m_district').value = centre.district || '';
            document.getElementById('m_state').value = centre.state || '';
            document.getElementById('m_centre_code').value = centre.centre_code || '';
            document.getElementById('m_chilling_center_id').value = centre.chilling_center_id || '';
            document.getElementById('m_vehicle_route_id').value = centre.vehicle_route_id || '';
            document.getElementById('m_block_id').value = centre.block_id || '';
            document.getElementById('m_collection_type').value = centre.collection_type || '';
            document.getElementById('m_milk_type').value = centre.milk_type || '';
            document.getElementById('m_collection_shift').value = centre.collection_shift || '';
            document.getElementById('m_payment_period').value = centre.payment_period || '';
            document.getElementById('m_admin_user_id').value = centre.admin_user_id || '';
            document.getElementById('m_user_limit').value = centre.user_limit || 10;
            document.getElementById('m_status').value = centre.status || 'active';
        } else {
            centreTitle.textContent = 'Add New Center';
            centreForm.action = storeUrl;
            centreMethod.disabled = true;
            document.getElementById('m_user_limit').value = 10;
            document.getElementById('m_status').value = 'active';
        }
        checkCentreFormValidity();
        centreModal.classList.remove('hidden');
        centreModal.classList.add('flex');
    }

    function closeCentreModal() {
        centreModal.classList.add('hidden');
        centreModal.classList.remove('flex');
    }
</script>
