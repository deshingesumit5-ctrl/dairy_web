<?php

namespace App\Http\Controllers;

use App\Models\Centre;
use App\Models\Role;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function index(Request $request): View
    {
        $authUser = $request->user();

        $roles = Role::with('centre')
            ->withCount('centreUsers')
            ->when(! $authUser->isMainDairyAdmin(), function ($q) use ($authUser) {
                $q->where(function ($sub) use ($authUser) {
                    $sub->where('level', 'main_dairy')
                        ->orWhereNull('centre_id')
                        ->orWhere('centre_id', $authUser->activeCentreId());
                });
            })
            ->latest('id')
            ->paginate(20);

        $organization = \App\Models\Organization::first();
        $centres = $authUser->isMainDairyAdmin()
            ? Centre::orderBy('name')->get()
            : Centre::where('id', $authUser->activeCentreId())->get();

        return view('roles.index', compact('roles', 'centres', 'organization'));
    }

    public function create(Request $request): View
    {
        $authUser = $request->user();
        $centres = $authUser->isMainDairyAdmin()
            ? Centre::orderBy('name')->get()
            : Centre::where('id', $authUser->activeCentreId())->get();

        return view('roles.form', ['role' => null, 'centres' => $centres]);
    }

    public function store(Request $request): RedirectResponse
    {
        $authUser = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'level' => ['required', 'string', 'max:100'],
            'is_flexible' => ['nullable', 'boolean'],
            'centre_id' => ['nullable', 'exists:centres,id'],
            'description' => ['nullable', 'string', 'max:255'],
            'permissions_json' => ['nullable', 'array'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $role = Role::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name'], '_') . '_' . Str::random(4),
            'level' => $validated['level'],
            'is_flexible' => (bool) ($validated['is_flexible'] ?? false),
            'centre_id' => $validated['centre_id'] ?? null,
            'description' => $validated['description'] ?? null,
            'permissions_json' => $validated['permissions_json'] ?? [],
            'is_default' => false,
            'is_active' => (bool) ($validated['is_active'] ?? true),
        ]);

        AuditLogger::log('roles', 'create', $role->id, null, $role->toArray(), $role->centre_id);

        return redirect()->route('roles.index')
            ->with('success', 'Role created successfully.');
    }

    public function edit(Request $request, Role $role): View
    {
        $authUser = $request->user();
        if (! $authUser->isMainDairyAdmin() && $role->centre_id !== $authUser->activeCentreId()) {
            abort(403, 'You can only edit roles belonging to your own Centre.');
        }

        $centres = $authUser->isMainDairyAdmin()
            ? Centre::orderBy('name')->get()
            : Centre::where('id', $authUser->activeCentreId())->get();

        return view('roles.form', compact('role', 'centres'));
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        $authUser = $request->user();
        if (! $authUser->isMainDairyAdmin() && $role->centre_id !== $authUser->activeCentreId()) {
            abort(403, 'You can only update roles belonging to your own Centre.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'level' => ['sometimes', 'required', 'string', 'max:100'],
            'is_flexible' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:255'],
            'permissions_json' => ['nullable', 'array'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $oldValues = $role->toArray();
        $role->update([
            'name' => $validated['name'],
            'level' => $validated['level'] ?? $role->level,
            'is_flexible' => (bool) ($validated['is_flexible'] ?? false),
            'description' => $validated['description'] ?? $role->description,
            'permissions_json' => $validated['permissions_json'] ?? [],
            'is_active' => (bool) ($validated['is_active'] ?? true),
        ]);

        AuditLogger::log('roles', 'update', $role->id, $oldValues, $role->fresh()->toArray(), $role->centre_id);

        return redirect()->route('roles.index')
            ->with('success', 'Role updated successfully.');
    }
}
