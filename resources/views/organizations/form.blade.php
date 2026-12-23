@extends('layouts.app')

@section('title', ($organization ? 'Edit' : 'Create') . ' Organization - Shriraj Dairy')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-900">{{ $organization ? 'Edit Main Dairy Organization' : 'Setup Main Dairy Organization' }}</h1>
        <a href="{{ route('organizations.index') }}" class="text-sm font-medium text-slate-600 hover:text-[#F97316]">&larr; Back</a>
    </div>

    <div class="bg-white rounded-2xl border border-orange-100 shadow-sm p-6 sm:p-8">
        <form method="POST"
              action="{{ $organization ? route('organizations.update', $organization) : route('organizations.store') }}"
              enctype="multipart/form-data"
              class="space-y-5"
              data-prevent-double-submit>
            @csrf
            @if ($organization)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="sm:col-span-2">
                    <label for="name" class="block text-sm font-medium text-slate-700">Organization Name <span class="text-red-500">*</span></label>
                    <input id="name" name="name" type="text" required value="{{ old('name', $organization?->name) }}"
                           class="mt-1.5 block w-full rounded-xl border {{ $errors->has('name') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                    @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">Email <span class="text-red-500">*</span></label>
                    <input id="email" name="email" type="email" required value="{{ old('email', $organization?->email) }}"
                           class="mt-1.5 block w-full rounded-xl border {{ $errors->has('email') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                    @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="mobile" class="block text-sm font-medium text-slate-700">10-Digit Mobile <span class="text-red-500">*</span></label>
                    <input id="mobile" name="mobile" type="text" pattern="\d{10}" maxlength="10" required value="{{ old('mobile', $organization?->mobile) }}"
                           class="mt-1.5 block w-full rounded-xl border {{ $errors->has('mobile') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                    @error('mobile') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="address_line_1" class="block text-sm font-medium text-slate-700">Address Line 1 <span class="text-red-500">*</span></label>
                    <input id="address_line_1" name="address_line_1" type="text" required value="{{ old('address_line_1', $organization?->address_line_1) }}"
                           class="mt-1.5 block w-full rounded-xl border {{ $errors->has('address_line_1') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                    @error('address_line_1') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="address_line_2" class="block text-sm font-medium text-slate-700">Address Line 2</label>
                    <input id="address_line_2" name="address_line_2" type="text" value="{{ old('address_line_2', $organization?->address_line_2) }}"
                           class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                </div>

                <div>
                    <label for="city" class="block text-sm font-medium text-slate-700">City <span class="text-red-500">*</span></label>
                    <input id="city" name="city" type="text" required value="{{ old('city', $organization?->city) }}"
                           class="mt-1.5 block w-full rounded-xl border {{ $errors->has('city') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                    @error('city') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="state" class="block text-sm font-medium text-slate-700">State <span class="text-red-500">*</span></label>
                    <input id="state" name="state" type="text" required value="{{ old('state', $organization?->state) }}"
                           class="mt-1.5 block w-full rounded-xl border {{ $errors->has('state') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                    @error('state') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="pin_code" class="block text-sm font-medium text-slate-700">6-Digit PIN Code <span class="text-red-500">*</span></label>
                    <input id="pin_code" name="pin_code" type="text" pattern="\d{6}" maxlength="6" required value="{{ old('pin_code', $organization?->pin_code) }}"
                           class="mt-1.5 block w-full rounded-xl border {{ $errors->has('pin_code') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                    @error('pin_code') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-slate-700">Status <span class="text-red-500">*</span></label>
                    <select id="status" name="status" required
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                        <option value="active" {{ old('status', $organization?->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $organization?->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div>
                    <label for="gst_number" class="block text-sm font-medium text-slate-700">GST Number</label>
                    <input id="gst_number" name="gst_number" type="text" value="{{ old('gst_number', $organization?->gst_number) }}"
                           class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                </div>

                <div>
                    <label for="registration_number" class="block text-sm font-medium text-slate-700">Registration Number</label>
                    <input id="registration_number" name="registration_number" type="text" value="{{ old('registration_number', $organization?->registration_number) }}"
                           class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/20 focus:outline-none">
                </div>

                <div class="sm:col-span-2">
                    <label for="logo" class="block text-sm font-medium text-slate-700">Logo (PNG/JPG/WEBP, max 2MB)</label>
                    <input id="logo" name="logo" type="file" accept="image/png,image/jpeg,image/webp"
                           class="mt-1.5 block w-full text-sm text-slate-600 file:mr-4 file:rounded-xl file:border-0 file:bg-orange-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-[#F97316] hover:file:bg-orange-100">
                    @error('logo') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="pt-4 flex justify-end gap-3">
                <a href="{{ route('organizations.index') }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">Cancel</a>
                <button type="submit" class="rounded-xl bg-[#F97316] px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-orange-600 transition">
                    {{ $organization ? 'Update Organization' : 'Save Organization' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
