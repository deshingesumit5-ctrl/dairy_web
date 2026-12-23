<?php

namespace App\Http\Controllers;

use App\Models\Centre;
use App\Models\Organization;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CentreController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $centres = Centre::with(['organization', 'adminUser'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('centre_code', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%");
                });
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $admins = User::where('is_active', true)->orderBy('name')->get();
        $suggestedCode = 'CTR-' . str_pad((string) (Centre::max('id') + 1), 3, '0', STR_PAD_LEFT);

        return view('centres.index', compact('centres', 'search', 'admins', 'suggestedCode'));
    }

    public function create(): View|RedirectResponse
    {
        $organization = Organization::first();
        if (! $organization) {
            return redirect()->route('organizations.create')
                ->with('error', 'Please create the Main Dairy Organization first.');
        }

        $admins = User::where('is_active', true)->orderBy('name')->get();
        $suggestedCode = 'CTR-' . str_pad((string) (Centre::max('id') + 1), 3, '0', STR_PAD_LEFT);

        return view('centres.form', [
            'centre' => null,
            'organization' => $organization,
            'admins' => $admins,
            'suggestedCode' => $suggestedCode,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $organization = Organization::firstOrFail();

        $validated = $request->validate([
            'centre_code' => ['required', 'string', 'max:30', 'unique:centres,centre_code'],
            'name' => ['required', 'string', 'max:255'],
            'admin_user_id' => ['nullable', 'exists:users,id'],
            'user_limit' => ['required', 'integer', 'min:1', 'max:1000'],
            'email' => ['nullable', 'email', 'max:255'],
            'mobile' => ['nullable', 'digits:10'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'pin_code' => ['nullable', 'digits:6'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $centre = Centre::create([
            ...$validated,
            'organization_id' => $organization->id,
            'centre_code' => strtoupper(trim($validated['centre_code'])),
        ]);

        AuditLogger::log('centres', 'create', $centre->id, null, $centre->toArray(), $centre->id);

        return redirect()->route('centres.index')
            ->with('success', 'Centre created successfully.');
    }

    public function edit(Centre $centre): View
    {
        $organization = $centre->organization;
        $admins = User::where('is_active', true)->orderBy('name')->get();

        return view('centres.form', [
            'centre' => $centre,
            'organization' => $organization,
            'admins' => $admins,
            'suggestedCode' => $centre->centre_code,
        ]);
    }

    public function update(Request $request, Centre $centre): RedirectResponse
    {
        $validated = $request->validate([
            'centre_code' => ['required', 'string', 'max:30', Rule::unique('centres', 'centre_code')->ignore($centre->id)],
            'name' => ['required', 'string', 'max:255'],
            'admin_user_id' => ['nullable', 'exists:users,id'],
            'user_limit' => ['required', 'integer', 'min:1', 'max:1000'],
            'email' => ['nullable', 'email', 'max:255'],
            'mobile' => ['nullable', 'digits:10'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'pin_code' => ['nullable', 'digits:6'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        // Only Main Dairy Admin can change user_limit
        if (! $request->user()->isMainDairyAdmin()) {
            $validated['user_limit'] = $centre->user_limit;
        }

        $oldValues = $centre->toArray();

        $centre->update([
            ...$validated,
            'centre_code' => strtoupper(trim($validated['centre_code'])),
        ]);

        AuditLogger::log('centres', 'update', $centre->id, $oldValues, $centre->fresh()->toArray(), $centre->id);

        return redirect()->route('centres.index')
            ->with('success', 'Centre updated successfully.');
    }

    public function toggleStatus(Centre $centre): RedirectResponse
    {
        $oldStatus = $centre->status;
        $newStatus = $oldStatus === 'active' ? 'inactive' : 'active';
        $centre->update(['status' => $newStatus]);

        AuditLogger::log('centres', 'status_change', $centre->id, ['status' => $oldStatus], ['status' => $newStatus], $centre->id);

        return redirect()->route('centres.index')
            ->with('success', "Centre {$centre->name} is now {$newStatus}.");
    }
}
