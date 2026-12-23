@extends('layouts.app')

@section('title', ($user ? 'Edit' : 'Add') . ' User - Shriraj Dairy')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-900">{{ $user ? 'Edit User' : 'Add New User' }}</h1>
        <a href="{{ route('users.index') }}" class="text-sm font-medium text-slate-600 hover:text-[#F97316]">&larr; Back</a>
    </div>

    <div class="bg-white rounded-2xl border border-orange-100 shadow-sm p-6 sm:p-8">
        <form method="POST"
              action="{{ $user ? route('users.update', $user) : route('users.store') }}"
              class="space-y-6"
              data-prevent-double-submit>
            @csrf
            @if ($user)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700">Full Name <span class="text-red-500">*</span></label>
                    <input id="name" name="name" type="text" required value="{{ old('name', $user?->name) }}"
                           class="mt-1.5 block w-full rounded-xl border {{ $errors->has('name') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:outline-none">
                    @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="username" class="block text-sm font-medium text-slate-700">Username <span class="text-red-500">*</span></label>
                    <input id="username" name="username" type="text" required value="{{ old('username', $user?->username) }}"
                           class="mt-1.5 block w-full rounded-xl border {{ $errors->has('username') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:outline-none">
                    @error('username') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">Email <span class="text-red-500">*</span></label>
                    <input id="email" name="email" type="email" required value="{{ old('email', $user?->email) }}"
                           class="mt-1.5 block w-full rounded-xl border {{ $errors->has('email') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:outline-none">
                    @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="user_type" class="block text-sm font-medium text-slate-700">User Type <span class="text-red-500">*</span></label>
                    <select id="user_type" name="user_type" required
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:outline-none">
                        @if (auth()->user()->isMainDairyAdmin())
                            <option value="main_dairy_admin" {{ old('user_type', $user?->user_type) === 'main_dairy_admin' ? 'selected' : '' }}>Main Dairy Admin</option>
                        @endif
                        <option value="centre_admin" {{ old('user_type', $user?->user_type) === 'centre_admin' ? 'selected' : '' }}>Centre Admin</option>
                        <option value="employee" {{ old('user_type', $user?->user_type ?? 'employee') === 'employee' ? 'selected' : '' }}>Employee</option>
                    </select>
                </div>

                @if (!$user)
                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700">Password <span class="text-red-500">*</span></label>
                        <input id="password" name="password" type="password" required
                               class="mt-1.5 block w-full rounded-xl border {{ $errors->has('password') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:outline-none">
                        @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-slate-700">Confirm Password <span class="text-red-500">*</span></label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required
                               class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:outline-none">
                    </div>
                @endif

                <div>
                    <label for="is_active" class="block text-sm font-medium text-slate-700">Account Status <span class="text-red-500">*</span></label>
                    <select id="is_active" name="is_active" required
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#F97316] focus:outline-none">
                        <option value="1" {{ old('is_active', $user?->is_active ?? true) ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ !old('is_active', $user?->is_active ?? true) ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>

            <!-- Multiple Centre Mapping -->
            <div class="pt-4 border-t border-orange-100">
                <h2 class="text-base font-semibold text-slate-900">Centre &amp; Role Mapping</h2>
                <p class="text-xs text-slate-500 mb-3">Assign this user to one or more Centres with a specific role per Centre.</p>
                @error('centres') <p class="mb-2 text-xs text-red-600">{{ $message }}</p> @enderror

                @php
                    $existingMappings = $user ? $user->centreUsers->keyBy('centre_id') : collect();
                @endphp

                <div class="space-y-2.5">
                    @foreach ($centres as $centre)
                        @php
                            $mapped = $existingMappings->get($centre->id);
                            $checked = in_array($centre->id, old('centres', $existingMappings->keys()->all()));
                        @endphp
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 rounded-xl border border-slate-200 p-3">
                            <label class="flex items-center gap-2.5 text-sm font-medium text-slate-800">
                                <input type="checkbox" name="centres[]" value="{{ $centre->id }}" {{ $checked ? 'checked' : '' }}
                                       class="h-4 w-4 rounded border-slate-300 text-[#F97316] focus:ring-[#F97316]">
                                <span>{{ $centre->name }} <span class="text-xs text-slate-400">({{ $centre->centre_code }} &bull; {{ $centre->availableSlots() }} slots left)</span></span>
                            </label>
                            <select name="roles[{{ $centre->id }}]"
                                    class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs focus:border-[#F97316] focus:outline-none">
                                <option value="">-- Select Role --</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}" {{ (int) old("roles.{$centre->id}", $mapped?->role_id) === $role->id ? 'selected' : '' }}>
                                        {{ $role->name }} ({{ ucfirst($role->level) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="pt-4 flex justify-end gap-3">
                <a href="{{ route('users.index') }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">Cancel</a>
                <button type="submit" class="rounded-xl bg-[#F97316] px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-orange-600 transition">
                    {{ $user ? 'Update User' : 'Create User' }}
                </button>
            </div>
        </form>
    </div>

    @if ($user && auth()->user()->isMainDairyAdmin())
        <div class="bg-white rounded-2xl border border-orange-100 shadow-sm p-6 sm:p-8">
            <h2 class="text-lg font-bold text-slate-900">Admin Password Reset</h2>
            <p class="text-xs text-slate-500 mb-4">Reset password for {{ $user->name }}. Existing sessions will be invalidated.</p>
            <form method="POST" action="{{ route('users.reset-password', $user) }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-700">New Password <span class="text-red-500">*</span></label>
                    <input type="password" name="new_password" required class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700">Confirm Password <span class="text-red-500">*</span></label>
                    <input type="password" name="new_password_confirmation" required class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <button type="submit" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">
                    Reset Password
                </button>
            </form>
        </div>
    @endif
</div>
@endsection
