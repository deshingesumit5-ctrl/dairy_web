<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class OrganizationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Organization::query()->orderBy('id', 'desc');
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('mobile', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            });
        }
        $organizations = $query->get();

        return view('organizations.index', compact('organizations'));
    }

    public function create(): View
    {
        return view('organizations.form', ['organization' => null]);
    }

    public function store(Request $request): RedirectResponse
    {

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'mobile' => ['required', 'digits:10'],
            'address_line_1' => ['required', 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'pin_code' => ['required', 'digits:6'],
            'gst_number' => ['nullable', 'string', 'max:30'],
            'registration_number' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'in:active,inactive'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('logos', 'public');
        }

        $org = Organization::create([
            ...$validated,
            'is_main_dairy' => true,
            'logo_path' => $logoPath,
        ]);

        AuditLogger::log('organizations', 'create', $org->id, null, $org->toArray());

        return redirect()->route('organizations.index')
            ->with('success', 'Main Dairy Organization created successfully.');
    }

    public function edit(Organization $organization): View
    {
        return view('organizations.form', compact('organization'));
    }

    public function update(Request $request, Organization $organization): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'mobile' => ['required', 'digits:10'],
            'address_line_1' => ['required', 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'pin_code' => ['required', 'digits:6'],
            'gst_number' => ['nullable', 'string', 'max:30'],
            'registration_number' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'in:active,inactive'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
        ]);

        $oldValues = $organization->toArray();

        $logoPath = $organization->logo_path;
        if ($request->hasFile('logo')) {
            if ($logoPath) {
                Storage::disk('public')->delete($logoPath);
            }
            $logoPath = $request->file('logo')->store('logos', 'public');
        }

        $organization->update([
            ...$validated,
            'logo_path' => $logoPath,
        ]);

        AuditLogger::log('organizations', 'update', $organization->id, $oldValues, $organization->fresh()->toArray());

        return redirect()->route('organizations.index')
            ->with('success', 'Organization details updated successfully.');
    }

    public function destroy(Organization $organization): RedirectResponse
    {
        $oldValues = $organization->toArray();
        if ($organization->logo_path) {
            Storage::disk('public')->delete($organization->logo_path);
        }
        $organization->delete();

        AuditLogger::log('organizations', 'delete', $oldValues['id'], $oldValues, null);

        return redirect()->route('organizations.index')
            ->with('success', 'Organization deleted successfully.');
    }
}
