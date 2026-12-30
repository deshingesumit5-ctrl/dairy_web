@extends('layouts.app')

@section('title', 'Farmer Details - Shriraj Dairy')

@section('content')
<div class="space-y-4">
    <div class="flex items-center justify-between gap-3">
        <div class="flex items-center gap-2 text-sm">
            <a href="{{ route('farmers.index') }}" class="inline-flex items-center justify-center h-8 w-8 rounded-full hover:bg-slate-200 text-slate-700 transition">
                &larr;
            </a>
            <h1 class="text-base font-bold text-[var(--color-heading)]">Farmer Details</h1>
        </div>

        <form method="POST" action="{{ route('farmers.destroy', $farmer) }}"
              onsubmit="return confirm('Delete this farmer?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="rounded border border-red-200 bg-red-50 px-3 py-1 text-xs font-semibold text-red-600 hover:bg-red-100">
                Delete
            </button>
        </form>
    </div>

    <div class="sd-card overflow-hidden">
        <div class="flex items-center justify-between px-4 py-2.5 bg-slate-50 border-b border-[var(--color-border)]">
            <h2 class="text-sm font-semibold text-[var(--color-heading)]">Personal Details</h2>
            <a href="{{ route('farmers.edit', $farmer) }}" class="text-xs font-semibold text-[var(--color-heading)] hover:text-[var(--color-primary)]">
                Edit
            </a>
        </div>

        <div class="p-5 space-y-5 text-[13px]">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-2.5">
                <div class="flex"><span class="w-40 text-slate-600">Farmer Code :</span><span class="font-medium text-slate-900">{{ $farmer->farmer_code }}</span></div>
                <div></div>
                <div class="flex"><span class="w-40 text-slate-600">First Name :</span><span class="font-medium text-slate-900">{{ $farmer->first_name }}</span></div>
                <div class="flex"><span class="w-40 text-slate-600">Last Name :</span><span class="font-medium text-slate-900">{{ $farmer->last_name }}</span></div>
                <div class="flex"><span class="w-40 text-slate-600">Name (English) :</span><span class="text-slate-900">{{ $farmer->name_english ?: '-' }}</span></div>
                <div class="flex"><span class="w-40 text-slate-600">Phone Number :</span><span class="text-slate-900">{{ $farmer->phone_number ?: '-' }}</span></div>
                <div class="flex"><span class="w-40 text-slate-600">Email :</span><span class="text-slate-900">{{ $farmer->email ?: '-' }}</span></div>
                <div class="flex"><span class="w-40 text-slate-600">Gender :</span><span class="text-slate-900">{{ $farmer->gender }}</span></div>
            </div>

            <div class="pt-3 border-t border-[var(--color-border)]">
                <h3 class="text-sm font-semibold text-[var(--color-heading)] underline mb-2.5">Milk Details</h3>
                <div class="space-y-2">
                    <div class="flex"><span class="w-40 text-slate-600">Milk Type :</span><span class="text-slate-900">{{ $farmer->milk_type }}</span></div>
                    <div class="flex"><span class="w-40 text-slate-600">Cow Milk Rate :</span><span class="text-slate-900">{{ $farmer->cow_milk_rate }}</span></div>
                    <div class="flex"><span class="w-40 text-slate-600">Buffalo Milk Rate :</span><span class="text-slate-900">{{ $farmer->buffalo_milk_rate }}</span></div>
                </div>
            </div>

            <div class="pt-3 border-t border-[var(--color-border)]">
                <h3 class="text-sm font-semibold text-[var(--color-heading)] underline mb-2.5">Bank Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-2">
                    <div class="flex"><span class="w-40 text-slate-600">Branch :</span><span class="text-slate-900">{{ $farmer->bank_branch ?: '-' }}</span></div>
                    <div class="flex"><span class="w-40 text-slate-600">Bank Name :</span><span class="text-slate-900">{{ $farmer->bank_name ?: '-' }}</span></div>
                    <div class="flex"><span class="w-40 text-slate-600">Account Number :</span><span class="text-slate-900">{{ $farmer->account_number ?: '-' }}</span></div>
                    <div class="flex"><span class="w-40 text-slate-600">IFSC Code :</span><span class="text-slate-900">{{ $farmer->ifsc_code ?: '-' }}</span></div>
                </div>
            </div>

            <div class="pt-3 border-t border-[var(--color-border)]">
                <h3 class="text-sm font-semibold text-[var(--color-heading)] underline mb-2.5">Additional Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-2">
                    <div class="flex"><span class="w-40 text-slate-600">FSSAI Code:</span><span class="text-slate-900">{{ $farmer->fssai_code ?: '-' }}</span></div>
                    <div class="flex"><span class="w-40 text-slate-600">FSSAI Expiry Date:</span><span class="text-slate-900">{{ $farmer->fssai_expiry_date?->format('d/m/Y') ?: '-' }}</span></div>
                    <div class="flex"><span class="w-40 text-slate-600">Aadhar Number:</span><span class="text-slate-900">{{ $farmer->aadhar_number ?: '-' }}</span></div>
                    <div class="flex"><span class="w-40 text-slate-600">Farmer ID:</span><span class="text-slate-900">{{ $farmer->farmer_id_code ?: '-' }}</span></div>
                    <div class="flex"><span class="w-40 text-slate-600">Status :</span><span class="font-semibold {{ $farmer->status === 'active' ? 'text-[var(--color-primary)]' : 'text-red-600' }}">{{ ucfirst($farmer->status) }}</span></div>
                </div>
            </div>

            <!-- Extra Information -->
            <div class="pt-3 border-t border-[var(--color-border)]">
                <div class="px-3 py-2 bg-slate-100 rounded mb-3">
                    <h3 class="text-sm font-semibold text-[var(--color-heading)]">Extra Information</h3>
                </div>
                @php
                    $extraFields = [
                        ['key' => 'etc_rate', 'label' => 'Etc', 'value' => $farmer->etc_rate !== null ? '+ ' . $farmer->etc_rate . ' ₹ / Liter' : '', 'raw' => $farmer->etc_rate],
                        ['key' => 'commission_cow', 'label' => 'Commission cow', 'value' => $farmer->commission_cow !== null ? '+ ' . $farmer->commission_cow . ' ₹ / Liter' : '', 'raw' => $farmer->commission_cow],
                        ['key' => 'commission_buffalo', 'label' => 'Commission buffalo', 'value' => $farmer->commission_buffalo !== null ? '+ ' . $farmer->commission_buffalo . ' ₹ / Liter' : '', 'raw' => $farmer->commission_buffalo],
                        ['key' => 'anamat_cow', 'label' => 'Anamat cow', 'value' => $farmer->anamat_cow !== null ? '- ' . $farmer->anamat_cow . ' ₹ / Liter' : '', 'raw' => $farmer->anamat_cow],
                        ['key' => 'anamat_buffalo', 'label' => 'Anamat buffalo', 'value' => $farmer->anamat_buffalo !== null ? '- ' . $farmer->anamat_buffalo . ' ₹ / Liter' : '', 'raw' => $farmer->anamat_buffalo],
                        ['key' => 'transport', 'label' => 'Transport', 'value' => $farmer->transport ?: '', 'raw' => $farmer->transport],
                        ['key' => 'installment_type', 'label' => 'Installment', 'value' => strtolower($farmer->installment_type ?? 'auto'), 'raw' => $farmer->installment_type ?? 'Auto'],
                    ];
                @endphp
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-2.5">
                    @foreach ($extraFields as $ef)
                        <div class="flex items-center gap-3">
                            <span class="w-40 text-slate-600">{{ $ef['label'] }} :</span>
                            <div class="flex-1 flex items-center justify-between rounded border border-slate-200 bg-slate-50/70 px-3 py-1.5">
                                <span class="text-slate-900">{{ $ef['value'] }}</span>
                                <button type="button"
                                        onclick="openExtraModal('{{ $ef['key'] }}', '{{ $ef['label'] }}', @json($ef['raw']))"
                                        class="text-[var(--color-heading)] hover:text-[var(--color-primary)]" title="Edit {{ $ef['label'] }}">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Extra Information Modal -->
<div id="extra-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <div class="bg-white rounded-lg border border-[var(--color-border)] shadow-xl w-full max-w-sm overflow-hidden">
        <div class="flex items-center justify-between px-4 py-3 bg-[var(--color-modal-header)] border-b border-[var(--color-border)]">
            <h3 class="text-sm font-bold text-slate-800">Extra Information</h3>
            <button type="button" onclick="closeExtraModal()" class="text-slate-600 hover:text-slate-900 text-lg leading-none">&times;</button>
        </div>
        <form method="POST" action="{{ route('farmers.update-extra', $farmer) }}" class="p-4 space-y-4" data-prevent-double-submit>
            @csrf
            @method('PATCH')
            <div class="flex items-center gap-3 text-sm">
                <span class="w-28 text-slate-600">Name :</span>
                <span id="extra-field-name" class="font-semibold text-slate-900"></span>
            </div>
            <div id="extra-input-row" class="flex items-center gap-3 text-sm"></div>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="closeExtraModal()" class="rounded border border-slate-300 bg-slate-100 px-5 py-1.5 text-xs font-medium text-slate-700">No</button>
                <button type="submit" class="rounded bg-[var(--color-primary)] px-5 py-1.5 text-xs font-semibold text-white">Save</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openExtraModal(key, label, rawVal) {
        document.getElementById('extra-field-name').textContent = label;
        const row = document.getElementById('extra-input-row');
        if (key === 'installment_type') {
            const opts = ['Auto', 'DeductionOff', 'Fixed']
                .map(o => `<option value="${o}" ${rawVal === o ? 'selected' : ''}>${o}</option>`)
                .join('');
            row.innerHTML = `<label class="w-28 text-slate-600">Deduction Type :</label>
                <select name="installment_type" class="flex-1 rounded border border-slate-300 bg-white px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">${opts}</select>`;
        } else {
            row.innerHTML = `<label class="w-28 text-slate-600">Amount :</label>
                <input type="text" name="${key}" value="${rawVal || ''}" class="flex-1 rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">`;
        }
        document.getElementById('extra-modal').classList.remove('hidden');
        document.getElementById('extra-modal').classList.add('flex');
    }

    function closeExtraModal() {
        document.getElementById('extra-modal').classList.add('hidden');
        document.getElementById('extra-modal').classList.remove('flex');
    }
</script>
@endsection
