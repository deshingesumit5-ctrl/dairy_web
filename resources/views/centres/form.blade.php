@extends('layouts.app')

@section('title', ($centre ? 'Edit' : 'Add') . ' Centre - Shriraj Dairy')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-900">{{ $centre ? 'Edit Centre' : 'Add New Centre' }}</h1>
        <a href="{{ route('centres.index') }}" class="text-sm font-medium text-slate-600 hover:text-[#F97316]">&larr; Back</a>
    </div>

    <div class="bg-white rounded-2xl border border-orange-100 shadow-sm p-6 sm:p-8">
        <form method="POST"
              action="{{ $centre ? route('centres.update', $centre) : route('centres.store') }}"
              class="space-y-5"
              data-prevent-double-submit>
            @csrf
            @if ($centre)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="centre_code" class="block text-sm font-medium text-slate-700">Centre Code <span class="text-red-500">*</span></label>
                    <input id="centre_code" name="centre_code" type="text" required value="{{ old('centre_code', $centre?->centre_code ?? $suggestedCode) }}"
                           class="mt-1.5 block w-full rounded-xl border {{ $errors->has('centre_code') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm uppercase focus:border-[#F97316] focus:outline-none">
                    @error('centre_code') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700">Centre Name <span class="text-red-500">*</span></label>
                    <input id="name" name="name" type="text" required value="{{ old('name', $centre?->name) }}"
                           class="mt-1.5 block w-full rounded-xl border {{ $errors->has('name') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:outline-none">
                    @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="admin_user_id" class="block text-sm font-medium text-slate-700">Centre Admin</label>
                    <select id="admin_user_id" name="admin_user_id"
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:outline-none">
                        <option value="">-- Select Admin --</option>
                        @foreach ($admins as $admin)
                            <option value="{{ $admin->id }}" {{ (int) old('admin_user_id', $centre?->admin_user_id) === $admin->id ? 'selected' : '' }}>
                                {{ $admin->name }} ({{ $admin->username ?? $admin->email }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="user_limit" class="block text-sm font-medium text-slate-700">Active User Limit <span class="text-red-500">*</span></label>
                    <input id="user_limit" name="user_limit" type="number" min="1" max="1000" required
                           value="{{ old('user_limit', $centre?->user_limit ?? 10) }}"
                           {{ !auth()->user()->isMainDairyAdmin() ? 'readonly' : '' }}
                           class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:outline-none {{ !auth()->user()->isMainDairyAdmin() ? 'bg-slate-100' : '' }}">
                    @error('user_limit') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $centre?->email) }}"
                           class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:outline-none">
                    @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="mobile" class="block text-sm font-medium text-slate-700">10-Digit Mobile</label>
                    <input id="mobile" name="mobile" type="text" pattern="\d{10}" maxlength="10" value="{{ old('mobile', $centre?->mobile) }}"
                           class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:outline-none">
                    @error('mobile') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="city" class="block text-sm font-medium text-slate-700">City</label>
                    <input id="city" name="city" type="text" value="{{ old('city', $centre?->city) }}"
                           class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:outline-none">
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-slate-700">Status <span class="text-red-500">*</span></label>
                    <select id="status" name="status" required
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:outline-none">
                        <option value="active" {{ old('status', $centre?->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $centre?->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>

            <div class="pt-4 flex justify-end gap-3">
                <a href="{{ route('centres.index') }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">Cancel</a>
                <button type="submit" class="rounded-xl bg-[#F97316] px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-orange-600 transition">
                    {{ $centre ? 'Update Centre' : 'Save Centre' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
