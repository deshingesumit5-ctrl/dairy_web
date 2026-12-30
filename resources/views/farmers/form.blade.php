@extends('layouts.app')

@section('title', ($farmer ? 'Edit' : 'Add') . ' Farmer - Shriraj Dairy')

@section('content')
<div class="space-y-4">
    <div class="flex items-center gap-2 text-sm">
        <a href="{{ $farmer ? route('farmers.show', $farmer) : route('farmers.index') }}"
           class="inline-flex items-center justify-center h-8 w-8 rounded-full hover:bg-slate-200 text-slate-700 transition">
            &larr;
        </a>
        <h1 class="text-base font-bold text-[var(--color-heading)]">{{ $farmer ? 'Edit Farmer' : 'Add Farmer' }}</h1>
    </div>

    <form method="POST"
          action="{{ $farmer ? route('farmers.update', $farmer) : route('farmers.store') }}"
          autocomplete="off"
          class="sd-card overflow-hidden"
          data-prevent-double-submit>
        @csrf
        @if ($farmer) @method('PUT') @endif

        <!-- Personal Details -->
        <div class="px-4 py-2.5 bg-slate-50 border-b border-[var(--color-border)]">
            <h2 class="text-sm font-semibold text-[var(--color-heading)]">Personal Details</h2>
        </div>

        <div class="p-5 space-y-5">
            <div class="flex items-center justify-center gap-6 text-sm">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="radio" name="farmer_type" value="Farmer" {{ old('farmer_type', $farmer?->farmer_type ?? 'Farmer') === 'Farmer' ? 'checked' : '' }}
                           class="text-[var(--color-primary)] focus:ring-[var(--color-primary)]">
                    <span>Farmer</span>
                </label>
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="radio" name="farmer_type" value="VLC" {{ old('farmer_type', $farmer?->farmer_type) === 'VLC' ? 'checked' : '' }}
                           class="text-[var(--color-primary)] focus:ring-[var(--color-primary)]">
                    <span>VLC</span>
                </label>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-3">
                <div class="flex items-center gap-3">
                    <label class="w-36 text-xs font-medium text-slate-700">Farmer Code : <span class="text-red-500">*</span></label>
                    <input name="farmer_code" type="text" required value="{{ old('farmer_code', $farmer?->farmer_code) }}"
                           class="flex-1 rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                </div>
                <div class="hidden md:block"></div>

                <div class="flex items-center gap-3">
                    <label class="w-36 text-xs font-medium text-slate-700">First Name : <span class="text-red-500">*</span></label>
                    <input name="first_name" type="text" required value="{{ old('first_name', $farmer?->first_name) }}"
                           class="flex-1 rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                </div>

                <div class="flex items-center gap-3">
                    <label class="w-36 text-xs font-medium text-slate-700">Last Name : <span class="text-red-500">*</span></label>
                    <input name="last_name" type="text" required value="{{ old('last_name', $farmer?->last_name) }}"
                           class="flex-1 rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                </div>

                <div class="flex items-center gap-3">
                    <label class="w-36 text-xs font-medium text-slate-700">Name (English) :</label>
                    <input name="name_english" type="text" value="{{ old('name_english', $farmer?->name_english) }}"
                           class="flex-1 rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                </div>

                <div class="flex items-center gap-3">
                    <label class="w-36 text-xs font-medium text-slate-700">Phone Number :</label>
                    <input name="phone_number" type="text" maxlength="10" pattern="\d{10}"
                           oninput="this.value=this.value.replace(/\D/g,'').slice(0,10)"
                           value="{{ old('phone_number', $farmer?->phone_number) }}"
                           class="flex-1 rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                </div>

                <div class="flex items-center gap-3">
                    <label class="w-36 text-xs font-medium text-slate-700">Email :</label>
                    <input name="email" type="email" value="{{ old('email', $farmer?->email) }}"
                           class="flex-1 rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                </div>

                <div class="flex items-center gap-3">
                    <label class="w-36 text-xs font-medium text-slate-700">Gender :</label>
                    <select name="gender" class="flex-1 rounded border border-slate-300 bg-white px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                        @foreach (['Male', 'Female', 'Other'] as $g)
                            <option value="{{ $g }}" {{ old('gender', $farmer?->gender ?? 'Male') === $g ? 'selected' : '' }}>{{ $g }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Milk Details -->
            <div class="pt-3 border-t border-[var(--color-border)]">
                <h3 class="text-sm font-semibold text-[var(--color-heading)] underline mb-3">Milk Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-3">
                    <div class="flex items-center gap-3">
                        <label class="w-36 text-xs font-medium text-slate-700">Milk Type : <span class="text-red-500">*</span></label>
                        <select name="milk_type" required class="flex-1 rounded border border-slate-300 bg-white px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                            <option value="">Select Milk Type</option>
                            @foreach (config('dairy.milk_types') as $mt)
                                <option value="{{ $mt }}" {{ old('milk_type', $farmer?->milk_type) === $mt ? 'selected' : '' }}>{{ $mt }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="hidden md:block"></div>

                    <div class="flex items-center gap-3">
                        <label class="w-36 text-xs font-medium text-slate-700">Cow Milk Rate : <span class="text-red-500">*</span></label>
                        <select name="cow_milk_rate" required class="flex-1 rounded border border-slate-300 bg-white px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                            <option value="As per Rate Chart" {{ old('cow_milk_rate', $farmer?->cow_milk_rate) === 'As per Rate Chart' ? 'selected' : '' }}>As per Rate Chart</option>
                            <option value="Fixed Rate" {{ old('cow_milk_rate', $farmer?->cow_milk_rate) === 'Fixed Rate' ? 'selected' : '' }}>Fixed Rate</option>
                        </select>
                    </div>
                    <div class="hidden md:block"></div>

                    <div class="flex items-center gap-3">
                        <label class="w-36 text-xs font-medium text-slate-700">Buffalo Milk Rate : <span class="text-red-500">*</span></label>
                        <select name="buffalo_milk_rate" required class="flex-1 rounded border border-slate-300 bg-white px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                            <option value="As per Rate Chart" {{ old('buffalo_milk_rate', $farmer?->buffalo_milk_rate) === 'As per Rate Chart' ? 'selected' : '' }}>As per Rate Chart</option>
                            <option value="Fixed Rate" {{ old('buffalo_milk_rate', $farmer?->buffalo_milk_rate) === 'Fixed Rate' ? 'selected' : '' }}>Fixed Rate</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Bank Details -->
            <div class="pt-3 border-t border-[var(--color-border)]">
                <h3 class="text-sm font-semibold text-[var(--color-heading)] underline mb-3">Bank Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-3">
                    <div class="flex items-center gap-3">
                        <label class="w-36 text-xs font-medium text-slate-700">Branch :</label>
                        <input name="bank_branch" type="text" value="{{ old('bank_branch', $farmer?->bank_branch) }}"
                               class="flex-1 rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                    </div>
                    <div class="flex items-center gap-3">
                        <label class="w-36 text-xs font-medium text-slate-700">Bank Name :</label>
                        <input name="bank_name" type="text" value="{{ old('bank_name', $farmer?->bank_name) }}"
                               class="flex-1 rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                    </div>
                    <div class="flex items-center gap-3">
                        <label class="w-36 text-xs font-medium text-slate-700">Account Number :</label>
                        <input name="account_number" type="text" value="{{ old('account_number', $farmer?->account_number) }}"
                               class="flex-1 rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                    </div>
                    <div class="flex items-center gap-3">
                        <label class="w-36 text-xs font-medium text-slate-700">IFSC Code :</label>
                        <input name="ifsc_code" type="text" value="{{ old('ifsc_code', $farmer?->ifsc_code) }}"
                               class="flex-1 rounded border border-slate-300 px-3 py-1.5 text-sm uppercase focus:border-[var(--color-primary)] focus:outline-none">
                    </div>
                </div>
            </div>

            <!-- Additional Details -->
            <div class="pt-3 border-t border-[var(--color-border)]">
                <h3 class="text-sm font-semibold text-[var(--color-heading)] underline mb-3">Additional Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-3">
                    <div class="flex items-center gap-3">
                        <label class="w-36 text-xs font-medium text-slate-700">FSSAI Code:</label>
                        <input name="fssai_code" type="text" value="{{ old('fssai_code', $farmer?->fssai_code) }}"
                               class="flex-1 rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                    </div>
                    <div class="flex items-center gap-3">
                        <label class="w-36 text-xs font-medium text-slate-700">FSSAI Expiry Date:</label>
                        <input name="fssai_expiry_date" type="date" value="{{ old('fssai_expiry_date', $farmer?->fssai_expiry_date?->format('Y-m-d')) }}"
                               class="flex-1 rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                    </div>
                    <div class="flex items-center gap-3">
                        <label class="w-36 text-xs font-medium text-slate-700">Aadhar Number:</label>
                        <input name="aadhar_number" type="text" maxlength="16" value="{{ old('aadhar_number', $farmer?->aadhar_number) }}"
                               class="flex-1 rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                    </div>
                    <div class="flex items-center gap-3">
                        <label class="w-36 text-xs font-medium text-slate-700">Farmer ID:</label>
                        <input name="farmer_id_code" type="text" value="{{ old('farmer_id_code', $farmer?->farmer_id_code) }}"
                               class="flex-1 rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                    </div>
                    <div class="flex items-center gap-3">
                        <label class="w-36 text-xs font-medium text-slate-700">Status : <span class="text-red-500">*</span></label>
                        <select name="status" required class="flex-1 rounded border border-slate-300 bg-white px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                            <option value="active" {{ old('status', $farmer?->status ?? 'active') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $farmer?->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Extra Information -->
            <div class="pt-3 border-t border-[var(--color-border)]">
                <div class="px-3 py-2 bg-slate-100 rounded mb-3">
                    <h3 class="text-sm font-semibold text-[var(--color-heading)]">Extra Information</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-3">
                    <div class="flex items-center gap-3">
                        <label class="w-36 text-xs font-medium text-slate-700">Etc :</label>
                        <input name="etc_rate" type="text" placeholder="e.g. 0.05" value="{{ old('etc_rate', $farmer?->etc_rate) }}"
                               class="flex-1 rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                    </div>
                    <div class="flex items-center gap-3">
                        <label class="w-36 text-xs font-medium text-slate-700">Commission cow :</label>
                        <input name="commission_cow" type="text" placeholder="e.g. 1.00" value="{{ old('commission_cow', $farmer?->commission_cow) }}"
                               class="flex-1 rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                    </div>
                    <div class="flex items-center gap-3">
                        <label class="w-36 text-xs font-medium text-slate-700">Commission buffalo :</label>
                        <input name="commission_buffalo" type="text" placeholder="e.g. 2.00" value="{{ old('commission_buffalo', $farmer?->commission_buffalo) }}"
                               class="flex-1 rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                    </div>
                    <div class="flex items-center gap-3">
                        <label class="w-36 text-xs font-medium text-slate-700">Anamat cow :</label>
                        <input name="anamat_cow" type="text" placeholder="e.g. 0.50" value="{{ old('anamat_cow', $farmer?->anamat_cow) }}"
                               class="flex-1 rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                    </div>
                    <div class="flex items-center gap-3">
                        <label class="w-36 text-xs font-medium text-slate-700">Anamat buffalo :</label>
                        <input name="anamat_buffalo" type="text" placeholder="e.g. 1.00" value="{{ old('anamat_buffalo', $farmer?->anamat_buffalo) }}"
                               class="flex-1 rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                    </div>
                    <div class="flex items-center gap-3">
                        <label class="w-36 text-xs font-medium text-slate-700">Transport :</label>
                        <input name="transport" type="text" value="{{ old('transport', $farmer?->transport) }}"
                               class="flex-1 rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                    </div>
                    <div class="flex items-center gap-3">
                        <label class="w-36 text-xs font-medium text-slate-700">Installment :</label>
                        <select name="installment_type" class="flex-1 rounded border border-slate-300 bg-white px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                            @foreach (['Auto', 'DeductionOff', 'Fixed'] as $inst)
                                <option value="{{ $inst }}" {{ old('installment_type', $farmer?->installment_type ?? 'Auto') === $inst ? 'selected' : '' }}>{{ $inst }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-[var(--color-border)] flex justify-end gap-3">
                <button type="reset" class="rounded border border-slate-300 bg-slate-100 px-6 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-200">
                    Reset
                </button>
                <button type="submit" class="rounded bg-[var(--color-primary)] px-7 py-1.5 text-sm font-semibold text-white hover:bg-[var(--color-primary-hover)] transition">
                    Save
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
