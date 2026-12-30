@extends('layouts.app')

@section('title', ($user ? 'Edit' : 'Add') . ' User - Shriraj Dairy')

@section('content')
@php
    $org = \App\Models\Organization::first();
@endphp

<div class="max-w-4xl mx-auto space-y-4">
    <div class="flex items-center gap-2 text-sm">
        <a href="{{ route('users.index') }}" class="inline-flex items-center justify-center h-8 w-8 rounded-full hover:bg-slate-200 text-slate-700 transition">
            &larr;
        </a>
        <h1 class="text-base font-bold text-[var(--color-heading)]">
            {{ $user ? 'Edit User' : 'Add User' }}
            @if ($org)
                <span class="font-normal">({{ $org->name }})</span>
            @endif
        </h1>
    </div>

    <div class="sd-card p-6">
        <form method="POST"
              action="{{ $user ? route('users.update', $user) : route('users.store') }}"
              autocomplete="off"
              class="space-y-5"
              data-prevent-double-submit>
            @csrf
            @if ($user)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-xs font-medium text-slate-700">Full Name <span class="text-red-500">*</span></label>
                    <input id="name" name="name" type="text" required value="{{ old('name', $user?->name) }}"
                           class="mt-1 block w-full rounded border {{ $errors->has('name') ? 'border-red-400' : 'border-slate-300' }} px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                    @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="username" class="block text-xs font-medium text-slate-700">Username / Mobile <span class="text-red-500">*</span></label>
                    <input id="username" name="username" type="text" required autocomplete="off" value="{{ old('username', $user?->username) }}"
                           class="mt-1 block w-full rounded border {{ $errors->has('username') ? 'border-red-400' : 'border-slate-300' }} px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                    @error('username') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="block text-xs font-medium text-slate-700">Email <span class="text-red-500">*</span></label>
                    <input id="email" name="email" type="email" required autocomplete="off" value="{{ old('email', $user?->email) }}"
                           class="mt-1 block w-full rounded border {{ $errors->has('email') ? 'border-red-400' : 'border-slate-300' }} px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                    @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="user_type" class="block text-xs font-medium text-slate-700">User Type <span class="text-red-500">*</span></label>
                    <select id="user_type" name="user_type" required
                            class="mt-1 block w-full rounded border border-slate-300 bg-white px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                        @if (auth()->user()->isMainDairyAdmin())
                            <option value="main_dairy_admin" {{ old('user_type', $user?->user_type) === 'main_dairy_admin' ? 'selected' : '' }}>Main Dairy Admin</option>
                        @endif
                        <option value="centre_admin" {{ old('user_type', $user?->user_type) === 'centre_admin' ? 'selected' : '' }}>Centre Admin</option>
                        <option value="employee" {{ old('user_type', $user?->user_type ?? 'employee') === 'employee' ? 'selected' : '' }}>Employee</option>
                    </select>
                </div>

                @if (!$user)
                    <div>
                        <label for="password" class="block text-xs font-medium text-slate-700">Password <span class="text-red-500">*</span></label>
                        <input id="password" name="password" type="password" required autocomplete="new-password"
                               class="mt-1 block w-full rounded border {{ $errors->has('password') ? 'border-red-400' : 'border-slate-300' }} px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                        @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-medium text-slate-700">Confirm Password <span class="text-red-500">*</span></label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                               class="mt-1 block w-full rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                    </div>
                @endif

                <div>
                    <label for="is_active" class="block text-xs font-medium text-slate-700">Account Status <span class="text-red-500">*</span></label>
                    <select id="is_active" name="is_active" required
                            class="mt-1 block w-full rounded border border-slate-300 bg-white px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                        <option value="1" {{ old('is_active', $user?->is_active ?? true) ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ !old('is_active', $user?->is_active ?? true) ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>

            <!-- Centre & Role Mapping (Permissions) -->
            <div class="pt-4 border-t border-[var(--color-border)]">
                <h2 class="text-sm font-bold text-[var(--color-heading)]">Centre &amp; Role Mapping (Permissions)</h2>
                <p class="text-xs text-slate-500 mb-3">Assign this user to one or more Centres with a specific role per Centre.</p>
                @error('centres') <p class="mb-2 text-xs text-red-600">{{ $message }}</p> @enderror

                @php
                    $existingMappings = $user ? $user->centreUsers->keyBy('centre_id') : collect();
                @endphp

                <div class="space-y-2">
                    @foreach ($centres as $centre)
                        @php
                            $mapped = $existingMappings->get($centre->id);
                            $checked = in_array($centre->id, old('centres', $existingMappings->keys()->all()));
                        @endphp
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 rounded border border-[var(--color-border)] p-2.5">
                            <label class="flex items-center gap-2 text-sm font-medium text-slate-800 cursor-pointer">
                                <input type="checkbox" name="centres[]" value="{{ $centre->id }}" {{ $checked ? 'checked' : '' }}
                                       class="h-4 w-4 rounded border-slate-300 text-[var(--color-primary)] focus:ring-[var(--color-primary)]">
                                <span>{{ $centre->name }} <span class="text-xs text-slate-400">({{ $centre->centre_code }})</span></span>
                            </label>

                            <select name="roles[{{ $centre->id }}]"
                                    class="sm:w-64 rounded border border-slate-300 bg-white px-2.5 py-1 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                                <option value="">-- Select Role --</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}" {{ (int) old("roles.{$centre->id}", $mapped?->role_id) === $role->id ? 'selected' : '' }}>
                                        {{ $role->name }} ({{ $role->level }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="pt-3 border-t border-[var(--color-border)] flex justify-end gap-3">
                <a href="{{ route('users.index') }}" class="rounded border border-slate-300 px-4 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Cancel</a>
                <button type="submit" class="rounded bg-[var(--color-primary)] px-6 py-1.5 text-sm font-semibold text-white hover:bg-[var(--color-primary-hover)] transition">
                    {{ $user ? 'Update User' : 'Save User' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
