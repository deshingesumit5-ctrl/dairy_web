@extends('layouts.app')

@section('title', $centre->name . ' - Center Information')

@section('content')
<div class="space-y-5">
    <!-- Top Breadcrumb / Back -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2 text-sm">
            <a href="{{ route('centres.index') }}" class="inline-flex items-center justify-center h-8 w-8 rounded-full hover:bg-slate-200 text-slate-700 transition" title="Back to Centres List">
                &larr;
            </a>
            <a href="{{ route('centres.index') }}" class="text-slate-500 hover:text-[var(--color-primary)]">Center Information</a>
            <span class="text-slate-400">-&gt;</span>
            <span class="font-bold text-[var(--color-heading)]">{{ $centre->name }}</span>
        </div>

        @if (auth()->user()->hasPermission('centres', 'delete'))
            <form method="POST" action="{{ route('centres.destroy', $centre) }}"
                  onsubmit="return confirm('Are you sure you want to delete {{ addslashes($centre->name) }}? This action cannot be undone.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-100 transition">
                    Delete Center
                </button>
            </form>
        @endif
    </div>

    <!-- Top Grid: Center Card & Location Card -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 items-start">
        <!-- Center Card -->
        <div class="sd-card overflow-hidden">
            <div class="flex items-center justify-between px-4 py-3 border-b border-[var(--color-border)]">
                <h2 class="text-sm font-bold text-[var(--color-heading)]">Center</h2>
                @if (auth()->user()->hasPermission('centres', 'edit'))
                    <button type="button" onclick='openCentreModal(@json($centre))'
                        class="inline-flex items-center gap-1 text-xs font-semibold text-[var(--color-heading)] hover:text-[var(--color-primary)]">
                        Edit
                    </button>
                @endif
            </div>
            <div class="divide-y divide-[var(--color-border)] text-[13px]">
                <div class="grid grid-cols-2 px-4 py-2.5">
                    <span class="text-slate-600 font-medium">Unique Id</span>
                    <span class="text-slate-900 font-mono font-semibold">{{ $centre->centre_code }}</span>
                </div>
                <div class="grid grid-cols-2 px-4 py-2.5">
                    <span class="text-slate-600 font-medium">Code</span>
                    <span class="text-slate-900">{{ $centre->centre_code }}</span>
                </div>
                <div class="grid grid-cols-2 px-4 py-2.5">
                    <span class="text-slate-600 font-medium">Center Name (mother tongue)</span>
                    <span class="text-slate-900">{{ $centre->name_marathi ?: '-' }}</span>
                </div>
                <div class="grid grid-cols-2 px-4 py-2.5">
                    <span class="text-slate-600 font-medium">Center Name (English)</span>
                    <span class="text-slate-900">{{ $centre->name }}</span>
                </div>
                <div class="grid grid-cols-2 px-4 py-2.5">
                    <span class="text-slate-600 font-medium">Address (mother tongue)</span>
                    <span class="text-slate-900">{{ $centre->address_marathi ?: collect([$centre->village, $centre->taluka, $centre->district])->filter()->implode(', ') ?: '-' }}</span>
                </div>
                <div class="grid grid-cols-2 px-4 py-2.5">
                    <span class="text-slate-600 font-medium">Address (English)</span>
                    <span class="text-slate-900">{{ $centre->address ?: collect([$centre->village, $centre->taluka, $centre->district, $centre->state])->filter()->implode(', ') ?: '-' }}</span>
                </div>
                <div class="grid grid-cols-2 px-4 py-2.5">
                    <span class="text-slate-600 font-medium">Chilling Center</span>
                    <span class="text-slate-900">{{ $centre->chillingCenter?->name ?? '-' }}</span>
                </div>
                <div class="grid grid-cols-2 px-4 py-2.5">
                    <span class="text-slate-600 font-medium">Vehicle Route</span>
                    <span class="text-slate-900">{{ $centre->vehicleRoute?->name ?? '-' }}</span>
                </div>
                <div class="grid grid-cols-2 px-4 py-2.5">
                    <span class="text-slate-600 font-medium">Block</span>
                    <span class="text-slate-900">{{ $centre->block?->name ?? '-' }}</span>
                </div>
            </div>
        </div>

        <!-- Location Card -->
        <div class="sd-card overflow-hidden">
            <div class="flex items-center justify-between px-4 py-3 border-b border-[var(--color-border)]">
                <h2 class="text-sm font-bold text-[var(--color-heading)]">Location</h2>
                <div class="flex items-center gap-3">
                    @if ($centre->latitude && $centre->longitude)
                        <a href="https://www.google.com/maps?q={{ $centre->latitude }},{{ $centre->longitude }}" target="_blank" rel="noopener"
                           class="text-xs font-semibold text-[var(--color-primary)] hover:underline">
                            View On Map
                        </a>
                    @endif
                    @if (auth()->user()->hasPermission('centres', 'edit'))
                        <button type="button" onclick="openLocationModal()"
                            class="text-xs font-semibold text-[var(--color-heading)] hover:text-[var(--color-primary)]">
                            Edit
                        </button>
                    @endif
                </div>
            </div>
            <div class="divide-y divide-[var(--color-border)] text-[13px]">
                <div class="grid grid-cols-2 px-4 py-2.5">
                    <span class="text-slate-600 font-medium">Latitude</span>
                    <span class="text-slate-900">{{ $centre->latitude ?? '-' }}</span>
                </div>
                <div class="grid grid-cols-2 px-4 py-2.5">
                    <span class="text-slate-600 font-medium">Longitude</span>
                    <span class="text-slate-900">{{ $centre->longitude ?? '-' }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Settings Card -->
    <div class="sd-card overflow-hidden">
        <div class="px-4 py-3 border-b border-[var(--color-border)] bg-teal-50/40">
            <h2 class="text-sm font-bold text-[var(--color-heading)]">Collection Settings</h2>
        </div>
        @php
            $settingsRows = [
                ['key' => 'collection_type', 'label' => 'Collection Type', 'value' => $centre->collection_type ?: '-'],
                ['key' => 'milk_type', 'label' => 'Milk Type', 'value' => $centre->milk_type ?: '-'],
                ['key' => 'collection_shift', 'label' => 'Collection Shift', 'value' => $centre->collection_shift ?: '-'],
                ['key' => 'payment_period', 'label' => 'Payment Period', 'value' => $centre->payment_period ?: '-'],
                ['key' => 'collection_input', 'label' => 'Collection Input', 'value' => $centre->collection_input ?: 'Manual + Automatic'],
                ['key' => 'offline_collection', 'label' => 'Offline Collection', 'value' => $centre->offline_collection ? 'On' : 'Off'],
                ['key' => 'morning_shift_time', 'label' => 'Morning Shift Time', 'value' => $centre->morning_shift_time ?: 'Not Available'],
                ['key' => 'evening_shift_time', 'label' => 'Evening Shift Time', 'value' => $centre->evening_shift_time ?: 'Not Available'],
                ['key' => 'print_format', 'label' => 'Print Format', 'value' => $centre->print_format ?: 'Format-1'],
                ['key' => 'previous_shift_bonus_penalty', 'label' => 'Previous Shift Bonus / Penalty', 'value' => $centre->previous_shift_bonus_penalty ?: '-'],
            ];
        @endphp
        <div class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:gap-x-6 text-[13px]">
            @foreach ($settingsRows as $row)
                <div class="flex items-center justify-between px-4 py-2.5 border-b border-[var(--color-border)]">
                    <div class="grid grid-cols-2 flex-1 gap-2">
                        <span class="font-semibold text-slate-700">{{ $row['label'] }}</span>
                        <span class="text-slate-800">{{ $row['value'] }}</span>
                    </div>
                    @if (auth()->user()->hasPermission('centres', 'edit'))
                        <button type="button" onclick="openSettingModal('{{ $row['key'] }}', '{{ $row['label'] }}')"
                            class="p-1 rounded hover:bg-slate-100 text-slate-500 hover:text-[var(--color-primary)]" title="Edit {{ $row['label'] }}">
                            &#8942;
                        </button>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <!-- Center Users Card -->
    <div class="sd-card overflow-hidden">
        <div class="flex items-center justify-between px-4 py-3 border-b border-[var(--color-border)]">
            <div>
                <h2 class="text-sm font-bold text-[var(--color-heading)]">Center Users</h2>
                <p class="text-xs text-slate-500">Active: {{ $centre->activeUserCount() }} / {{ $centre->user_limit }} ({{ $centre->availableSlots() }} slots left)</p>
            </div>
            @if (auth()->user()->hasPermission('centres', 'edit'))
                <button type="button" onclick="openAddUserModal()"
                    {{ $centre->availableSlots() <= 0 ? 'disabled' : '' }}
                    class="text-xs font-semibold text-[var(--color-heading)] hover:text-[var(--color-primary)] disabled:opacity-40 disabled:cursor-not-allowed">
                    + Add User
                </button>
            @endif
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[var(--color-border)] text-[13px]">
                <thead class="bg-slate-50 text-left text-xs font-semibold text-slate-600">
                    <tr>
                        <th class="px-4 py-2">Name</th>
                        <th class="px-4 py-2">Mobile</th>
                        <th class="px-4 py-2">Role</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--color-border)]">
                    @forelse ($centre->centreUsers as $cu)
                        <tr>
                            <td class="px-4 py-2 font-medium text-slate-900">{{ $cu->user?->name ?? '-' }}</td>
                            <td class="px-4 py-2 text-slate-700">{{ $cu->user?->mobile ?? '-' }}</td>
                            <td class="px-4 py-2 text-[var(--color-primary)] font-medium">{{ $cu->role?->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-6 text-center text-slate-500">No users assigned to this centre.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@include('centres._modal')

<!-- Location Edit Modal -->
<div id="location-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <div class="bg-white rounded-lg border border-[var(--color-border)] shadow-xl w-full max-w-md overflow-hidden">
        <div class="flex items-center justify-between px-4 py-3 bg-[var(--color-modal-header)] border-b border-[var(--color-border)]">
            <h3 class="text-sm font-bold text-slate-800">Edit Location</h3>
            <button type="button" onclick="closeLocationModal()" class="text-slate-600 hover:text-slate-900 text-lg leading-none">&times;</button>
        </div>
        <form method="POST" action="{{ route('centres.update-location', $centre) }}" class="p-4 space-y-3" data-prevent-double-submit>
            @csrf
            @method('PATCH')
            <div>
                <label for="loc_lat" class="block text-xs font-medium text-slate-700">Latitude</label>
                <input id="loc_lat" name="latitude" type="text" value="{{ $centre->latitude }}"
                       class="mt-1 block w-full rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
            </div>
            <div>
                <label for="loc_lng" class="block text-xs font-medium text-slate-700">Longitude</label>
                <input id="loc_lng" name="longitude" type="text" value="{{ $centre->longitude }}"
                       class="mt-1 block w-full rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
            </div>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="closeLocationModal()" class="rounded border border-slate-300 px-4 py-1.5 text-xs font-medium text-slate-700">Cancel</button>
                <button type="submit" class="rounded bg-[var(--color-primary)] px-4 py-1.5 text-xs font-semibold text-white">Save</button>
            </div>
        </form>
    </div>
</div>

<!-- Single Setting Edit Modal -->
<div id="setting-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <div class="bg-white rounded-lg border border-[var(--color-border)] shadow-xl w-full max-w-md overflow-hidden">
        <div class="flex items-center justify-between px-4 py-3 bg-[var(--color-modal-header)] border-b border-[var(--color-border)]">
            <h3 id="setting-modal-title" class="text-sm font-bold text-slate-800">Edit Setting</h3>
            <button type="button" onclick="closeSettingModal()" class="text-slate-600 hover:text-slate-900 text-lg leading-none">&times;</button>
        </div>
        <form method="POST" action="{{ route('centres.update-settings', $centre) }}" class="p-4 space-y-3" data-prevent-double-submit>
            @csrf
            @method('PATCH')
            <div id="setting-input-container"></div>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="closeSettingModal()" class="rounded border border-slate-300 px-4 py-1.5 text-xs font-medium text-slate-700">Cancel</button>
                <button type="submit" class="rounded bg-[var(--color-primary)] px-4 py-1.5 text-xs font-semibold text-white">Save</button>
            </div>
        </form>
    </div>
</div>

<!-- Add User Modal -->
<div id="add-user-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <div class="bg-white rounded-lg border border-[var(--color-border)] shadow-xl w-full max-w-md overflow-hidden">
        <div class="flex items-center justify-between px-4 py-3 bg-[var(--color-modal-header)] border-b border-[var(--color-border)]">
            <h3 class="text-sm font-bold text-slate-800">Add Center User</h3>
            <button type="button" onclick="closeAddUserModal()" class="text-slate-600 hover:text-slate-900 text-lg leading-none">&times;</button>
        </div>
        <form method="POST" action="{{ route('centres.users.store', $centre) }}" class="p-4 space-y-3" data-prevent-double-submit>
            @csrf
            <div>
                <label for="au_user_id" class="block text-xs font-medium text-slate-700">User</label>
                <select id="au_user_id" name="user_id" required class="mt-1 block w-full rounded border border-slate-300 px-3 py-1.5 text-sm bg-white focus:border-[var(--color-primary)] focus:outline-none">
                    <option value="">Select User</option>
                    @foreach ($availableUsers as $u)
                        <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->mobile }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="au_role_id" class="block text-xs font-medium text-slate-700">Role</label>
                <select id="au_role_id" name="role_id" required class="mt-1 block w-full rounded border border-slate-300 px-3 py-1.5 text-sm bg-white focus:border-[var(--color-primary)] focus:outline-none">
                    <option value="">Select Role</option>
                    @foreach ($roles as $r)
                        <option value="{{ $r->id }}">{{ $r->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="closeAddUserModal()" class="rounded border border-slate-300 px-4 py-1.5 text-xs font-medium text-slate-700">Cancel</button>
                <button type="submit" class="rounded bg-[var(--color-primary)] px-4 py-1.5 text-xs font-semibold text-white">Add</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openLocationModal() {
        document.getElementById('location-modal').classList.remove('hidden');
        document.getElementById('location-modal').classList.add('flex');
    }
    function closeLocationModal() {
        document.getElementById('location-modal').classList.add('hidden');
        document.getElementById('location-modal').classList.remove('flex');
    }
    function openAddUserModal() {
        document.getElementById('add-user-modal').classList.remove('hidden');
        document.getElementById('add-user-modal').classList.add('flex');
    }
    function closeAddUserModal() {
        document.getElementById('add-user-modal').classList.add('hidden');
        document.getElementById('add-user-modal').classList.remove('flex');
    }

    const settingOptions = {
        collection_type: @json(config('dairy.collection_types')),
        milk_type: @json(config('dairy.milk_types')),
        collection_shift: @json(config('dairy.collection_shifts')),
        payment_period: @json(config('dairy.payment_periods')),
        collection_input: @json(config('dairy.collection_inputs')),
        print_format: @json(config('dairy.print_formats')),
    };

    const currentSettings = {
        collection_type: @json($centre->collection_type),
        milk_type: @json($centre->milk_type),
        collection_shift: @json($centre->collection_shift),
        payment_period: @json($centre->payment_period),
        collection_input: @json($centre->collection_input),
        offline_collection: @json($centre->offline_collection ? '1' : '0'),
        morning_shift_time: @json($centre->morning_shift_time),
        evening_shift_time: @json($centre->evening_shift_time),
        print_format: @json($centre->print_format),
        previous_shift_bonus_penalty: @json($centre->previous_shift_bonus_penalty),
    };

    function openSettingModal(key, label) {
        document.getElementById('setting-modal-title').textContent = 'Edit ' + label;
        const container = document.getElementById('setting-input-container');
        const val = currentSettings[key] ?? '';

        if (key === 'offline_collection') {
            container.innerHTML = `<label class="block text-xs font-medium text-slate-700">${label}</label>
                <select name="offline_collection" class="mt-1 block w-full rounded border border-slate-300 px-3 py-1.5 text-sm bg-white">
                    <option value="1" ${val === '1' ? 'selected' : ''}>On</option>
                    <option value="0" ${val === '0' ? 'selected' : ''}>Off</option>
                </select>`;
        } else if (settingOptions[key]) {
            const opts = settingOptions[key].map(o => `<option value="${o}" ${val === o ? 'selected' : ''}>${o}</option>`).join('');
            container.innerHTML = `<label class="block text-xs font-medium text-slate-700">${label}</label>
                <select name="${key}" class="mt-1 block w-full rounded border border-slate-300 px-3 py-1.5 text-sm bg-white">${opts}</select>`;
        } else {
            container.innerHTML = `<label class="block text-xs font-medium text-slate-700">${label}</label>
                <input type="text" name="${key}" value="${val || ''}" class="mt-1 block w-full rounded border border-slate-300 px-3 py-1.5 text-sm">`;
        }

        document.getElementById('setting-modal').classList.remove('hidden');
        document.getElementById('setting-modal').classList.add('flex');
    }

    function closeSettingModal() {
        document.getElementById('setting-modal').classList.add('hidden');
        document.getElementById('setting-modal').classList.remove('flex');
    }
</script>
@endsection
