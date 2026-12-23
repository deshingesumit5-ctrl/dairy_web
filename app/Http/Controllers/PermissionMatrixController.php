<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PermissionMatrixController extends Controller
{
    private const RESTRICTED_FOR_CENTRE_ADMIN = ['organizations', 'centres', 'centre_features'];

    public function index(Request $request): View
    {
        $authUser = $request->user();

        $roles = Role::where('is_active', true)
            ->when(! $authUser->isMainDairyAdmin(), function ($q) use ($authUser) {
                $q->where('centre_id', $authUser->activeCentreId());
            })
            ->orderBy('name')
            ->get();

        $selectedRoleId = $request->query('role_id') ?? $roles->first()?->id;
        $selectedRole = $selectedRoleId ? Role::with('permissions')->find($selectedRoleId) : null;

        $permissions = Permission::orderBy('module')->orderBy('action')->get()->groupBy('module');

        return view('permissions.index', compact('roles', 'selectedRole', 'permissions'));
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        $authUser = $request->user();

        if (! $authUser->isMainDairyAdmin() && $role->centre_id !== $authUser->activeCentreId()) {
            abort(403, 'You can only configure permissions for your own Centre roles.');
        }

        $permissionIds = $request->input('permissions', []);

        if (! $authUser->isMainDairyAdmin()) {
            $restrictedIds = Permission::whereIn('module', self::RESTRICTED_FOR_CENTRE_ADMIN)->pluck('id')->all();
            if (array_intersect($permissionIds, $restrictedIds)) {
                abort(403, 'Centre Admin cannot grant Main Dairy restricted permissions.');
            }
        }

        $oldPerms = $role->permissions()->pluck('permissions.id')->all();
        $role->permissions()->sync($permissionIds);

        AuditLogger::log('permissions', 'update_matrix', $role->id, ['permissions' => $oldPerms], ['permissions' => $permissionIds], $role->centre_id);

        return redirect()->route('permissions.index', ['role_id' => $role->id])
            ->with('success', "Permissions updated for role '{$role->name}'.");
    }
}
