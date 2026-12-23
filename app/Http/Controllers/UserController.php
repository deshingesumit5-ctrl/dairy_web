<?php

namespace App\Http\Controllers;

use App\Models\Centre;
use App\Models\CentreUser;
use App\Models\Role;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $authUser = $request->user();
        $search = trim((string) $request->query('search', ''));

        $users = User::with(['centreUsers.centre', 'centreUsers.role'])
            ->when(! $authUser->isMainDairyAdmin(), function ($q) use ($authUser) {
                $centreId = $authUser->activeCentreId();
                $q->whereHas('centreUsers', fn ($sub) => $sub->where('centre_id', $centreId));
            })
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $centres = $authUser->isMainDairyAdmin()
            ? Centre::where('status', 'active')->orderBy('name')->get()
            : Centre::where('id', $authUser->activeCentreId())->get();

        $roles = Role::where('is_active', true)->orderBy('name')->get();

        return view('users.index', compact('users', 'search', 'centres', 'roles'));
    }

    public function create(Request $request): View
    {
        $authUser = $request->user();
        $centres = $authUser->isMainDairyAdmin()
            ? Centre::where('status', 'active')->orderBy('name')->get()
            : Centre::where('id', $authUser->activeCentreId())->get();

        $roles = Role::where('is_active', true)->orderBy('name')->get();

        return view('users.form', [
            'user' => null,
            'centres' => $centres,
            'roles' => $roles,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $authUser = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:80', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'user_type' => ['required', 'in:main_dairy_admin,centre_admin,employee'],
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&#^()_\-+=]).+$/',
                'confirmed',
            ],
            'is_active' => ['required', 'boolean'],
            'centres' => ['nullable', 'array'],
            'centres.*' => ['exists:centres,id'],
            'roles' => ['nullable', 'array'],
        ]);

        if (! $authUser->isMainDairyAdmin() && $validated['user_type'] === 'main_dairy_admin') {
            abort(403, 'Centre Admin cannot create Main Dairy Admin.');
        }

        $selectedCentres = $request->input('centres', []);
        $roleMap = $request->input('roles', []);

        // Step 7: Validate Centre User Limit for each selected centre if user is active
        if ((bool) $validated['is_active']) {
            foreach ($selectedCentres as $centreId) {
                $centre = Centre::findOrFail($centreId);
                if ($centre->availableSlots() <= 0) {
                    return back()->withInput()
                        ->withErrors(['centres' => "Centre '{$centre->name}' has reached its active user limit ({$centre->user_limit})."]);
                }
            }
        }

        $user = DB::transaction(function () use ($validated, $selectedCentres, $roleMap) {
            $user = User::create([
                'name' => $validated['name'],
                'username' => strtolower(trim($validated['username'])),
                'email' => strtolower(trim($validated['email'])),
                'user_type' => $validated['user_type'],
                'password' => Hash::make($validated['password']),
                'is_active' => (bool) $validated['is_active'],
            ]);

            foreach ($selectedCentres as $centreId) {
                $roleId = $roleMap[$centreId] ?? null;
                if ($roleId) {
                    $role = Role::where('id', $roleId)->where('is_active', true)->first();
                    if (! $role) {
                        $roleId = null;
                    }
                }
                CentreUser::create([
                    'user_id' => $user->id,
                    'centre_id' => $centreId,
                    'role_id' => $roleId,
                    'is_active' => true,
                ]);
            }

            return $user;
        });

        AuditLogger::log('users', 'create', $user->id, null, [
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'user_type' => $user->user_type,
            'centres' => $selectedCentres,
        ]);

        return redirect()->route('users.index')
            ->with('success', 'User created successfully.');
    }

    public function edit(Request $request, User $user): View
    {
        $authUser = $request->user();
        $centres = $authUser->isMainDairyAdmin()
            ? Centre::orderBy('name')->get()
            : Centre::where('id', $authUser->activeCentreId())->get();

        $roles = Role::where('is_active', true)->orderBy('name')->get();
        $user->load('centreUsers');

        return view('users.form', compact('user', 'centres', 'roles'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $authUser = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:80', 'alpha_dash', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'user_type' => ['required', 'in:main_dairy_admin,centre_admin,employee'],
            'is_active' => ['required', 'boolean'],
            'centres' => ['nullable', 'array'],
            'centres.*' => ['exists:centres,id'],
            'roles' => ['nullable', 'array'],
        ]);

        $selectedCentres = array_map('intval', $request->input('centres', []));
        $roleMap = $request->input('roles', []);

        // Step 7: Check user limit for newly added centres
        if ((bool) $validated['is_active']) {
            $existingActiveCentreIds = $user->centreUsers()->where('is_active', true)->pluck('centre_id')->all();
            foreach ($selectedCentres as $centreId) {
                if (! in_array($centreId, $existingActiveCentreIds, true)) {
                    $centre = Centre::findOrFail($centreId);
                    if ($centre->availableSlots() <= 0) {
                        return back()->withInput()
                            ->withErrors(['centres' => "Centre '{$centre->name}' has reached its active user limit ({$centre->user_limit})."]);
                    }
                }
            }
        }

        $oldValues = ['name' => $user->name, 'username' => $user->username, 'email' => $user->email, 'user_type' => $user->user_type, 'is_active' => $user->is_active];

        DB::transaction(function () use ($user, $validated, $selectedCentres, $roleMap, $authUser) {
            $user->update([
                'name' => $validated['name'],
                'username' => strtolower(trim($validated['username'])),
                'email' => strtolower(trim($validated['email'])),
                'user_type' => $validated['user_type'],
                'is_active' => (bool) $validated['is_active'],
            ]);

            if ($authUser->isMainDairyAdmin()) {
                // Remove unchecked centres
                $user->centreUsers()->whereNotIn('centre_id', $selectedCentres)->delete();
            }

            foreach ($selectedCentres as $centreId) {
                $roleId = $roleMap[$centreId] ?? null;
                CentreUser::updateOrCreate(
                    ['user_id' => $user->id, 'centre_id' => $centreId],
                    ['role_id' => $roleId ?: null]
                );
            }
        });

        AuditLogger::log('users', 'update', $user->id, $oldValues, $validated);

        return redirect()->route('users.index')
            ->with('success', 'User updated successfully.');
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        if (! $request->user()->isMainDairyAdmin()) {
            abort(403, 'Only Main Dairy Admin can reset user passwords.');
        }

        $validated = $request->validate([
            'new_password' => [
                'required',
                'string',
                'min:8',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&#^()_\-+=]).+$/',
                'confirmed',
            ],
        ]);

        $user->update(['password' => Hash::make($validated['new_password'])]);
        DB::table('sessions')->where('user_id', $user->id)->delete();

        AuditLogger::log('users', 'admin_password_reset', $user->id);

        return back()->with('success', "Password reset for {$user->name} and existing sessions invalidated.");
    }

    public function deactivateFromCentre(Request $request, User $user, Centre $centre): RedirectResponse
    {
        $authUser = $request->user();

        if (! $authUser->isMainDairyAdmin()) {
            if ($authUser->activeCentreId() !== $centre->id) {
                abort(403, 'Centre Admin can only deactivate employees of their own Centre.');
            }
        }

        $validated = $request->validate([
            'deactivation_reason' => ['required', 'string', 'max:500'],
        ]);

        $mapping = CentreUser::where('user_id', $user->id)
            ->where('centre_id', $centre->id)
            ->firstOrFail();

        $mapping->update([
            'is_active' => false,
            'deactivation_reason' => $validated['deactivation_reason'],
            'deactivated_at' => now(),
            'deactivated_by' => $authUser->id,
        ]);

        AuditLogger::log('users', 'deactivate_centre_access', $user->id, ['is_active' => true], [
            'is_active' => false,
            'centre_id' => $centre->id,
            'reason' => $validated['deactivation_reason'],
        ], $centre->id);

        return back()->with('success', "{$user->name} has been deactivated from {$centre->name}.");
    }

    public function reactivateInCentre(Request $request, User $user, Centre $centre): RedirectResponse
    {
        $authUser = $request->user();

        if (! $authUser->isMainDairyAdmin() && $authUser->activeCentreId() !== $centre->id) {
            abort(403, 'Centre Admin can only reactivate employees of their own Centre.');
        }

        if ($centre->availableSlots() <= 0) {
            return back()->with('error', "Cannot reactivate: Centre '{$centre->name}' has reached its active user limit ({$centre->user_limit}).");
        }

        $mapping = CentreUser::where('user_id', $user->id)
            ->where('centre_id', $centre->id)
            ->firstOrFail();

        $mapping->update([
            'is_active' => true,
            'deactivation_reason' => null,
            'deactivated_at' => null,
            'deactivated_by' => null,
        ]);

        AuditLogger::log('users', 'reactivate_centre_access', $user->id, ['is_active' => false], ['is_active' => true], $centre->id);

        return back()->with('success', "{$user->name} has been reactivated in {$centre->name}.");
    }
}
