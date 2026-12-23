@extends('layouts.app')

@section('title', ($role ? 'Edit' : 'Add') . ' Role - Shriraj Dairy')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-900">{{ $role ? 'Edit Role' : 'Create Role' }}</h1>
        <a href="{{ route('roles.index') }}" class="text-sm font-medium text-slate-600 hover:text-[#F97316]">&larr; Back</a>
    </div>

    <div class="bg-white rounded-2xl border border-orange-100 shadow-sm p-6 sm:p-8">
        <form method="POST" action="{{ $role ? route('roles.update', $role) : route('roles.store') }}" class="space-y-5" data-prevent-double-submit>
            @csrf
            @if ($role) @method('PUT') @endif

            <div>
                <label class="block text-sm font-medium text-slate-700">Role Name <span class="text-red-500">*</span></label>
                <input name="name" type="text" required value="{{ old('name', $role?->name) }}"
                       class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:outline-none">
                @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            @if (!$role)
                <div>
                    <label class="block text-sm font-medium text-slate-700">Role Level <span class="text-red-500">*</span></label>
                    <select name="level" required class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:outline-none">
                        @if (auth()->user()->isMainDairyAdmin())
                            <option value="main_dairy">Main Dairy</option>
                        @endif
                        <option value="centre" selected>Centre</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700">Centre (for Centre-level roles)</label>
                    <select name="centre_id" class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:outline-none">
                        @if (auth()->user()->isMainDairyAdmin())
                            <option value="">-- Global Centre Role --</option>
                        @endif
                        @foreach ($centres as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div>
                <label class="block text-sm font-medium text-slate-700">Description</label>
                <input name="description" type="text" value="{{ old('description', $role?->description) }}"
                       class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700">Status <span class="text-red-500">*</span></label>
                <select name="is_active" required class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:outline-none">
                    <option value="1" {{ old('is_active', $role?->is_active ?? true) ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ !old('is_active', $role?->is_active ?? true) ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div class="pt-4 flex justify-end gap-3">
                <a href="{{ route('roles.index') }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600">Cancel</a>
                <button type="submit" class="rounded-xl bg-[#F97316] px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-orange-600">
                    {{ $role ? 'Update Role' : 'Create Role' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
