@extends('layouts.app')

@section('title', 'Organisation Details - Shriraj Dairy')

@section('content')
<div class="space-y-5">
    <!-- Top Bar -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2">
            <span class="inline-flex h-7 w-7 items-center justify-center rounded-md bg-teal-50 text-[var(--color-primary)]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </span>
            <h1 class="text-lg font-bold text-[var(--color-heading)]">Organisation Details</h1>
        </div>

        <div class="flex items-center gap-5 text-sm font-semibold text-[var(--color-heading)]">
            @if (auth()->user()->hasPermission('users', 'view'))
                <a href="{{ route('users.index') }}" class="inline-flex items-center gap-1.5 hover:text-[var(--color-primary)] transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span>User Management</span>
                </a>
            @endif
            @if (auth()->user()->hasPermission('roles', 'view'))
                <a href="{{ route('roles.index') }}" class="inline-flex items-center gap-1.5 hover:text-[var(--color-primary)] transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span>Role Management</span>
                </a>
            @endif
        </div>
    </div>

    @if ($organization)
        <!-- Top 2-Column Cards: Organisation & Billing Info -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 items-start">
            <!-- Organisation Card -->
            <div class="sd-card overflow-hidden">
                <div class="px-4 py-3 border-b border-[var(--color-border)]">
                    <h2 class="text-sm font-bold text-[var(--color-heading)]">Organisation</h2>
                </div>
                <div class="divide-y divide-[var(--color-border)] text-[13px]">
                    <div class="grid grid-cols-2 px-4 py-2.5">
                        <span class="font-semibold text-slate-700">Organisation Name</span>
                        <span class="text-slate-900">{{ $organization->name }}</span>
                    </div>
                    <div class="grid grid-cols-2 px-4 py-2.5">
                        <span class="font-semibold text-slate-700">Phone Number</span>
                        <span class="text-slate-900">{{ $organization->mobile }}</span>
                    </div>
                    <div class="grid grid-cols-2 px-4 py-2.5">
                        <span class="font-semibold text-slate-700">Address</span>
                        <span class="text-slate-900">{{ collect([$organization->address_line_1, $organization->city, $organization->state])->filter()->implode(', ') }}</span>
                    </div>
                </div>
            </div>

            <!-- Billing Info Card -->
            <div class="sd-card overflow-hidden">
                <div class="flex items-center justify-between px-4 py-3 border-b border-[var(--color-border)]">
                    <h2 class="text-sm font-bold text-[var(--color-heading)]">Billing Info</h2>
                    @if (auth()->user()->hasPermission('organizations', 'edit'))
                        <button type="button" onclick="openBillingModal()"
                            class="text-xs font-semibold text-[var(--color-heading)] hover:text-[var(--color-primary)]">
                            Edit
                        </button>
                    @endif
                </div>
                <div class="px-4 py-2.5 text-xs text-slate-600 border-b border-[var(--color-border)] bg-slate-50/60">
                    After any purchase from Shriraj Dairy, the payment receipt will be created with the below mentioned details
                </div>
                <div class="divide-y divide-[var(--color-border)] text-[13px]">
                    <div class="grid grid-cols-2 px-4 py-2.5">
                        <span class="font-semibold text-slate-700">Name</span>
                        <span class="text-slate-900">{{ $organization->name }}</span>
                    </div>
                    <div class="grid grid-cols-2 px-4 py-2.5">
                        <span class="font-semibold text-slate-700">Address</span>
                        <span class="text-slate-900">{{ collect([$organization->address_line_1, $organization->city])->filter()->implode(', ') }} ({{ $organization->pin_code }})</span>
                    </div>
                    <div class="grid grid-cols-2 px-4 py-2.5">
                        <span class="font-semibold text-slate-700">Pincode</span>
                        <span class="text-slate-900">{{ $organization->pin_code }}</span>
                    </div>
                    <div class="grid grid-cols-2 px-4 py-2.5">
                        <span class="font-semibold text-slate-700">Phone Number</span>
                        <span class="text-slate-900">{{ $organization->mobile }}</span>
                    </div>
                    <div class="grid grid-cols-2 px-4 py-2.5">
                        <span class="font-semibold text-slate-700">Email</span>
                        <span class="text-slate-900">{{ $organization->email }}</span>
                    </div>
                    <div class="grid grid-cols-2 px-4 py-2.5">
                        <span class="font-semibold text-slate-700">GSTIN</span>
                        <span class="text-slate-900">{{ $organization->gst_number ?: '-' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Cards: Vehicles, Vehicle Routes, Blocks -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 items-start">
            <!-- Vehicles -->
            <div class="sd-card overflow-hidden">
                <div class="flex items-center justify-between px-4 py-2.5 border-b border-[var(--color-border)]">
                    <h2 class="text-sm font-bold text-[var(--color-heading)]">Vehicles</h2>
                    <span class="text-lg font-bold text-[var(--color-heading)] leading-none">+</span>
                </div>
                <table class="min-w-full border-collapse text-[13px]">
                    <thead class="bg-slate-50 text-left text-xs font-semibold text-slate-700 border-b border-[var(--color-border)]">
                        <tr>
                            <th class="px-3 py-2 border-r border-[var(--color-border)]">Code</th>
                            <th class="px-3 py-2 border-r border-[var(--color-border)]">Name</th>
                            <th class="px-3 py-2">Number</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="3" class="px-3 py-3 text-slate-500">No Records Found.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Vehicle Routes -->
            <div class="sd-card overflow-hidden">
                <div class="flex items-center justify-between px-4 py-2.5 border-b border-[var(--color-border)]">
                    <h2 class="text-sm font-bold text-[var(--color-heading)]">Vehicle Routes</h2>
                    <span class="text-lg font-bold text-[var(--color-heading)] leading-none">+</span>
                </div>
                <table class="min-w-full border-collapse text-[13px]">
                    <thead class="bg-slate-50 text-left text-xs font-semibold text-slate-700 border-b border-[var(--color-border)]">
                        <tr>
                            <th class="px-3 py-2 border-r border-[var(--color-border)]">Code</th>
                            <th class="px-3 py-2 border-r border-[var(--color-border)]">Name</th>
                            <th class="px-3 py-2">Vehicles</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--color-border)]">
                        @forelse ($vehicleRoutes as $vr)
                            <tr>
                                <td class="px-3 py-2 border-r border-[var(--color-border)]">VR-{{ $vr->id }}</td>
                                <td class="px-3 py-2 border-r border-[var(--color-border)]">{{ $vr->name }}</td>
                                <td class="px-3 py-2">-</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-3 py-3 text-slate-500">No Records Found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Blocks -->
            <div class="sd-card overflow-hidden">
                <div class="flex items-center justify-between px-4 py-2.5 border-b border-[var(--color-border)]">
                    <h2 class="text-sm font-bold text-[var(--color-heading)]">Blocks</h2>
                    <span class="text-lg font-bold text-[var(--color-heading)] leading-none">+</span>
                </div>
                <table class="min-w-full border-collapse text-[13px]">
                    <thead class="bg-slate-50 text-left text-xs font-semibold text-slate-700 border-b border-[var(--color-border)]">
                        <tr>
                            <th class="px-3 py-2 border-r border-[var(--color-border)]">Code</th>
                            <th class="px-3 py-2">Name</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--color-border)]">
                        @forelse ($blocks as $blk)
                            <tr>
                                <td class="px-3 py-2 border-r border-[var(--color-border)]">BLK-{{ $blk->id }}</td>
                                <td class="px-3 py-2">{{ $blk->name }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="px-3 py-3 text-slate-500">No Records Found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Edit Billing Info Modal -->
        <div id="billing-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
            <div class="bg-white rounded-lg border border-[var(--color-border)] shadow-2xl w-full max-w-lg overflow-hidden">
                <div class="flex items-center justify-between px-4 py-3 bg-[var(--color-modal-header)] border-b border-[var(--color-border)]">
                    <h3 class="text-sm font-bold text-slate-800">Edit Billing Info</h3>
                    <button type="button" onclick="closeBillingModal()" class="text-slate-600 hover:text-slate-900 text-lg leading-none">&times;</button>
                </div>
                <form method="POST" action="{{ route('organizations.update', $organization) }}" class="p-4 space-y-3" data-prevent-double-submit>
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="{{ $organization->status }}">
                    <input type="hidden" name="state" value="{{ $organization->state }}">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-medium text-slate-700">Name</label>
                            <input name="name" type="text" required value="{{ $organization->name }}"
                                   class="mt-1 block w-full rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-700">Address</label>
                            <input name="address_line_1" type="text" required value="{{ $organization->address_line_1 }}"
                                   class="mt-1 block w-full rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-700">City</label>
                            <input name="city" type="text" required value="{{ $organization->city }}"
                                   class="mt-1 block w-full rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-700">Pincode</label>
                            <input name="pin_code" type="text" required maxlength="6" value="{{ $organization->pin_code }}"
                                   class="mt-1 block w-full rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-700">Phone Number</label>
                            <input name="mobile" type="text" required maxlength="10" pattern="\d{10}"
                                   oninput="this.value=this.value.replace(/\D/g,'').slice(0,10)"
                                   value="{{ $organization->mobile }}"
                                   class="mt-1 block w-full rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-700">Email</label>
                            <input name="email" type="email" required value="{{ $organization->email }}"
                                   class="mt-1 block w-full rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-700">GSTIN</label>
                            <input name="gst_number" type="text" value="{{ $organization->gst_number }}"
                                   class="mt-1 block w-full rounded border border-slate-300 px-3 py-1.5 text-sm focus:border-[var(--color-primary)] focus:outline-none">
                        </div>
                    </div>
                    <div class="pt-3 border-t border-[var(--color-border)] flex justify-end gap-2">
                        <button type="button" onclick="closeBillingModal()" class="rounded border border-slate-300 px-4 py-1.5 text-xs font-medium text-slate-700">Cancel</button>
                        <button type="submit" class="rounded bg-[var(--color-primary)] px-5 py-1.5 text-xs font-semibold text-white">Save</button>
                    </div>
                </form>
            </div>
        </div>
        <script>
            function openBillingModal() {
                document.getElementById('billing-modal').classList.remove('hidden');
                document.getElementById('billing-modal').classList.add('flex');
            }
            function closeBillingModal() {
                document.getElementById('billing-modal').classList.add('hidden');
                document.getElementById('billing-modal').classList.remove('flex');
            }
        </script>
    @else
        <div class="sd-card p-6 text-center text-slate-600">
            No organisation found.
            @if (auth()->user()->hasPermission('organizations', 'add'))
                <a href="{{ route('organizations.create') }}" class="ml-2 font-semibold text-[var(--color-primary)] hover:underline">+ Create Organisation</a>
            @endif
        </div>
    @endif
</div>
@endsection
