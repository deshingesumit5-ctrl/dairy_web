@extends('layouts.app')

@section('title', ($role ? 'Edit' : 'Add') . ' Role - Shriraj Dairy')

@section('content')
@php
    $org = \App\Models\Organization::first();
    $levels = [
        'All Center/BMC in Organisation',
        'All Center/BMC in Block',
        'All Center/BMC in Route',
        'All Center/BMC in CC',
        'CC only',
        'BMC only',
        'Center Only',
    ];
    $permissionGroups = [
        'Collection' => ['Collection View', 'Collection Add', 'Collection Update', 'Collection Delete', 'Bulk Delete', 'Shift Time Restrictions'],
        'Farmer' => ['Farmer View', 'Farmer Add', 'Farmer Update'],
        'Government Anudan' => ['Farmer Animal View', 'Farmer Animal Manage'],
        'Center Information' => ['Center Information View', 'Center Information Change'],
        'Rate Chart' => ['Rate Chart View', 'Rate Chart Change'],
        'Expense' => ['Dairy Expense'],
        'Report Collection' => ['Block Wise Summary', 'Consolidated Collection', 'CDA (Collection-Dispatch-Actual Received)', 'CDA Summary', 'CDA Variance', 'Variance Collection', 'Dispatch', 'Farmer Wise Summary', 'Collection Time Analysis', 'VLC MIS Report'],
        'Report Cattle Feed Sale' => ['Date Wise', 'Farmer Wise', 'Sale Summary', 'Feed Sale Register'],
        'Report Cattle Feed Purchase' => ['Stock Summary', 'Stock Purchase', 'Dealer Payment', 'Feed Wise Profit Loss'],
        'Report Milk Sale' => ['Date Wise'],
        'Report' => ['Reports', 'Collection Report', 'Invoice Report', 'Loan/Advance Report', 'Milk Sale Report', 'Other Report', 'Report Expense'],
        'Other' => ['Ignore auto input setting', 'Farmer Passbook', 'Incentive Report', 'Excel Download', 'Milk Profit Loss'],
        'Food' => ['Cattle Feed View', 'Cattle Feed Add', 'Cattle Feed Update', 'Cattle Feed Delete', 'Cattle Feed Rate Change for Sale', 'Food Payment Register', 'Cattle Feed Stock', 'Cattle Feed Stock (Add/Update)', 'Cattle Feed Dealer', 'Dealer Payment', 'Dealer Payment (Add/Update/Delete)'],
        'Dashboard' => ['Dashboard View'],
        'Loan' => ['Advance View', 'Advance Add', 'Advance Update', 'Advance Delete', 'Advance Payment Receive'],
        'Deduction Additions' => ['Transactions View', 'Transactions Add', 'Transactions Update', 'Transactions Delete'],
        'Farmer Invoice' => ['Invoice View', 'Invoice Save', 'Invoice Delete'],
        'Annual Bonus' => ['Annual Bonus', 'Annual Bonus Save/Delete'],
        'Notice Board' => ['Notice Board', 'New Notice', 'Update Notice', 'Delete Notice'],
        'Milk Sale' => ['Milk Sale View', 'Milk Sale Add/Update/Delete', 'Sale Customer', 'Sale Customer Add/Update', 'Milk Sale Update', 'Milk Sale Bill', 'Milk Sale Bill Save', 'Milk Sale Delete', 'Milk Sale Bill Delete', 'Sale Purchase Report', 'Customer Khata', 'Customer Khata Add Entry', 'Customer Khata Update', 'Customer Khata Delete'],
        'Milk Dispatch' => ['Dispatch View', 'Dispatch Add', 'Dispatch Change', 'Dispatch Delete'],
    ];
    $selectedPerms = old('permissions_json', $role?->permissions_json ?? []);
    $totalPerms = collect($permissionGroups)->flatten()->count();
@endphp

<div class="space-y-4">
    <div class="flex items-center gap-2 text-sm">
        <a href="{{ route('roles.index') }}" class="inline-flex items-center justify-center h-8 w-8 rounded-full hover:bg-slate-200 text-slate-700 transition">
            &larr;
        </a>
        <h1 class="text-base font-bold text-[var(--color-heading)]">
            {{ $role ? 'Edit Role' : 'Add Role' }}
            @if ($org)
                <span class="font-normal">({{ $org->name }})</span>
            @endif
        </h1>
    </div>

    <form id="role-form" method="POST" action="{{ $role ? route('roles.update', $role) : route('roles.store') }}" class="space-y-4" data-prevent-double-submit>
        @csrf
        @if ($role) @method('PUT') @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-center">
            <div class="flex items-center gap-3">
                <label for="role_name" class="text-xs font-medium text-slate-700 whitespace-nowrap w-24">Role Name :</label>
                <input id="role_name" name="name" type="text" required value="{{ old('name', $role?->name) }}"
                       class="flex-1 rounded border border-slate-300 bg-white px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
            </div>

            <div class="flex items-center gap-3">
                <label for="role_level" class="text-xs font-medium text-slate-700 whitespace-nowrap w-16">Level :</label>
                <select id="role_level" name="level" required
                        class="flex-1 rounded border border-slate-300 bg-white px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                    <option value="">Select Level</option>
                    @foreach ($levels as $lvl)
                        <option value="{{ $lvl }}" {{ old('level', $role?->level) === $lvl ? 'selected' : '' }}>{{ $lvl }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <label class="inline-flex items-center gap-2 text-xs text-slate-700 cursor-pointer">
            <input type="checkbox" name="is_flexible" value="1" {{ old('is_flexible', $role?->is_flexible) ? 'checked' : '' }}
                   class="rounded border-slate-300 text-[var(--color-primary)] focus:ring-[var(--color-primary)]">
            <span>Flexible: Able to change permission of the user after assigning this role.</span>
        </label>

        <div class="flex justify-end">
            <button type="button" id="toggle-expand-all" class="text-xs font-semibold text-[var(--color-heading)] hover:text-[var(--color-primary)]">
                Expand All &#8964;
            </button>
        </div>

        <!-- Center Level Accordion -->
        <div class="sd-card overflow-hidden">
            <button type="button" id="center-level-toggle"
                    class="w-full flex items-center justify-between px-4 py-3 text-sm font-semibold text-[var(--color-heading)] bg-white hover:bg-slate-50">
                <span>&gt; Center Level - <span id="checked-count">{{ count($selectedPerms) }}</span>/{{ $totalPerms }}</span>
            </button>

            <div id="center-level-body" class="border-t border-[var(--color-border)] p-4 space-y-5">
                @foreach ($permissionGroups as $groupName => $items)
                    <div class="pb-4 border-b border-[var(--color-border)] last:border-b-0 last:pb-0">
                        <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-800 mb-2.5 cursor-pointer">
                            <input type="checkbox" class="group-toggle rounded border-slate-300 text-[var(--color-primary)]" data-group="{{ Str::slug($groupName) }}">
                            <span>{{ $groupName }}</span>
                        </label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2 pl-6">
                            @foreach ($items as $item)
                                <label class="inline-flex items-center gap-2 text-xs text-slate-700 cursor-pointer">
                                    <input type="checkbox" name="permissions_json[]" value="{{ $item }}"
                                           data-group-item="{{ Str::slug($groupName) }}"
                                           {{ in_array($item, $selectedPerms, true) ? 'checked' : '' }}
                                           class="perm-checkbox rounded border-slate-300 text-[var(--color-primary)] focus:ring-[var(--color-primary)]">
                                    <span>{{ $item }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-2">
            <button type="reset" onclick="setTimeout(updateCount, 10)"
                    class="rounded border border-slate-300 bg-white px-5 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                &#8634; Reset
            </button>
            <button type="submit"
                    class="rounded border border-[var(--color-primary)] bg-[var(--color-primary)] px-6 py-1.5 text-sm font-semibold text-white hover:bg-[var(--color-primary-hover)]">
                Save
            </button>
        </div>
    </form>
</div>

<script>
    const bodyEl = document.getElementById('center-level-body');
    const toggleBtn = document.getElementById('center-level-toggle');
    const expandAllBtn = document.getElementById('toggle-expand-all');

    toggleBtn?.addEventListener('click', () => bodyEl.classList.toggle('hidden'));
    expandAllBtn?.addEventListener('click', () => bodyEl.classList.toggle('hidden'));

    function updateCount() {
        const count = document.querySelectorAll('.perm-checkbox:checked').length;
        document.getElementById('checked-count').textContent = count;
    }

    document.querySelectorAll('.perm-checkbox').forEach(cb => {
        cb.addEventListener('change', updateCount);
    });

    document.querySelectorAll('.group-toggle').forEach(gt => {
        gt.addEventListener('change', function () {
            const grp = this.dataset.group;
            document.querySelectorAll(`[data-group-item="${grp}"]`).forEach(cb => {
                cb.checked = this.checked;
            });
            updateCount();
        });
    });
</script>
@endsection
