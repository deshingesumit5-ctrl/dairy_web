<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCentreRequest;
use App\Http\Requests\UpdateCentreRequest;
use App\Models\Block;
use App\Models\Centre;
use App\Models\CentreUser;
use App\Models\ChillingCenter;
use App\Models\Organization;
use App\Models\Role;
use App\Models\User;
use App\Models\VehicleRoute;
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
        $blockId = $request->query('block_id');
        $chillingCenterId = $request->query('chilling_center_id');
        $vehicleRouteId = $request->query('vehicle_route_id');

        $allowedSorts = ['centre_code', 'name_marathi', 'name', 'village', 'taluka', 'district', 'created_at'];
        $sort = in_array($request->query('sort'), $allowedSorts, true) ? $request->query('sort') : 'id';
        $direction = $request->query('direction') === 'asc' ? 'asc' : 'desc';

        $centres = Centre::with(['organization', 'adminUser', 'block', 'chillingCenter', 'vehicleRoute'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('name_marathi', 'like', "%{$search}%")
                        ->orWhere('centre_code', 'like', "%{$search}%")
                        ->orWhere('village', 'like', "%{$search}%")
                        ->orWhere('taluka', 'like', "%{$search}%")
                        ->orWhere('district', 'like', "%{$search}%");
                });
            })
            ->when($blockId, fn ($q) => $q->where('block_id', $blockId))
            ->when($chillingCenterId, fn ($q) => $q->where('chilling_center_id', $chillingCenterId))
            ->when($vehicleRouteId, fn ($q) => $q->where('vehicle_route_id', $vehicleRouteId))
            ->orderBy($sort, $direction)
            ->paginate(15)
            ->withQueryString();

        $admins = User::where('is_active', true)->orderBy('name')->get();
        $blocks = Block::where('is_active', true)->orderBy('name')->get();
        $chillingCenters = ChillingCenter::where('is_active', true)->orderBy('name')->get();
        $vehicleRoutes = VehicleRoute::where('is_active', true)->orderBy('name')->get();
        $suggestedCode = 'CTR-' . str_pad((string) (Centre::max('id') + 1), 3, '0', STR_PAD_LEFT);

        return view('centres.index', compact(
            'centres',
            'search',
            'blockId',
            'chillingCenterId',
            'vehicleRouteId',
            'sort',
            'direction',
            'admins',
            'blocks',
            'chillingCenters',
            'vehicleRoutes',
            'suggestedCode'
        ));
    }

    public function create(): View|RedirectResponse
    {
        $organization = Organization::first();
        if (! $organization) {
            return redirect()->route('organizations.create')
                ->with('error', 'Please create the Main Dairy Organization first.');
        }

        $admins = User::where('is_active', true)->orderBy('name')->get();
        $blocks = Block::where('is_active', true)->orderBy('name')->get();
        $chillingCenters = ChillingCenter::where('is_active', true)->orderBy('name')->get();
        $vehicleRoutes = VehicleRoute::where('is_active', true)->orderBy('name')->get();
        $suggestedCode = 'CTR-' . str_pad((string) (Centre::max('id') + 1), 3, '0', STR_PAD_LEFT);

        return view('centres.form', [
            'centre' => null,
            'organization' => $organization,
            'admins' => $admins,
            'blocks' => $blocks,
            'chillingCenters' => $chillingCenters,
            'vehicleRoutes' => $vehicleRoutes,
            'suggestedCode' => $suggestedCode,
        ]);
    }

    public function store(StoreCentreRequest $request): RedirectResponse
    {
        $organization = Organization::firstOrFail();
        $validated = $request->validated();

        $code = trim((string) ($validated['centre_code'] ?? ''));
        if ($code === '') {
            $code = 'CTR-' . str_pad((string) (Centre::max('id') + 1), 3, '0', STR_PAD_LEFT);
        }

        $centre = Centre::create([
            ...$validated,
            'organization_id' => $organization->id,
            'centre_code' => strtoupper($code),
        ]);

        AuditLogger::log('centres', 'create', $centre->id, null, $centre->toArray(), $centre->id);

        return redirect()->route('centres.index')
            ->with('success', 'Centre created successfully.');
    }

    public function show(Centre $centre): View
    {
        $centre->load([
            'organization',
            'adminUser',
            'block',
            'chillingCenter',
            'vehicleRoute',
            'centreUsers.user',
            'centreUsers.role',
        ]);

        $admins = User::where('is_active', true)->orderBy('name')->get();
        $blocks = Block::where('is_active', true)->orderBy('name')->get();
        $chillingCenters = ChillingCenter::where('is_active', true)->orderBy('name')->get();
        $vehicleRoutes = VehicleRoute::where('is_active', true)->orderBy('name')->get();

        $assignedUserIds = $centre->centreUsers()->pluck('user_id');
        $availableUsers = User::where('is_active', true)
            ->whereNotIn('id', $assignedUserIds)
            ->orderBy('name')
            ->get();
        $roles = Role::orderBy('name')->get();

        return view('centres.show', compact(
            'centre',
            'admins',
            'blocks',
            'chillingCenters',
            'vehicleRoutes',
            'availableUsers',
            'roles'
        ));
    }

    public function edit(Centre $centre): View
    {
        $organization = $centre->organization;
        $admins = User::where('is_active', true)->orderBy('name')->get();
        $blocks = Block::where('is_active', true)->orderBy('name')->get();
        $chillingCenters = ChillingCenter::where('is_active', true)->orderBy('name')->get();
        $vehicleRoutes = VehicleRoute::where('is_active', true)->orderBy('name')->get();

        return view('centres.form', [
            'centre' => $centre,
            'organization' => $organization,
            'admins' => $admins,
            'blocks' => $blocks,
            'chillingCenters' => $chillingCenters,
            'vehicleRoutes' => $vehicleRoutes,
            'suggestedCode' => $centre->centre_code,
        ]);
    }

    public function update(UpdateCentreRequest $request, Centre $centre): RedirectResponse
    {
        $validated = $request->validated();

        if (! $request->user()->isMainDairyAdmin()) {
            $validated['user_limit'] = $centre->user_limit;
        }

        $code = trim((string) ($validated['centre_code'] ?? ''));
        if ($code === '') {
            $code = $centre->centre_code;
        }

        $oldValues = $centre->toArray();

        $centre->update([
            ...$validated,
            'centre_code' => strtoupper($code),
        ]);

        AuditLogger::log('centres', 'update', $centre->id, $oldValues, $centre->fresh()->toArray(), $centre->id);

        return redirect()->back()
            ->with('success', 'Centre updated successfully.');
    }

    public function updateLocation(Request $request, Centre $centre): RedirectResponse
    {
        $validated = $request->validate([
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $oldValues = $centre->only(['latitude', 'longitude']);
        $centre->update($validated);

        AuditLogger::log('centres', 'update_location', $centre->id, $oldValues, $centre->only(['latitude', 'longitude']), $centre->id);

        return redirect()->route('centres.show', $centre)
            ->with('success', 'Location updated successfully.');
    }

    public function updateSettings(Request $request, Centre $centre): RedirectResponse
    {
        $validated = $request->validate([
            'collection_type' => ['sometimes', 'required', Rule::in(config('dairy.collection_types'))],
            'milk_type' => ['sometimes', 'required', Rule::in(config('dairy.milk_types'))],
            'collection_shift' => ['sometimes', 'required', Rule::in(config('dairy.collection_shifts'))],
            'payment_period' => ['sometimes', 'required', Rule::in(config('dairy.payment_periods'))],
            'collection_input' => ['sometimes', 'nullable', Rule::in(config('dairy.collection_inputs'))],
            'offline_collection' => ['sometimes', 'boolean'],
            'morning_shift_time' => ['sometimes', 'nullable', 'string', 'max:50'],
            'evening_shift_time' => ['sometimes', 'nullable', 'string', 'max:50'],
            'print_format' => ['sometimes', 'nullable', Rule::in(config('dairy.print_formats'))],
            'previous_shift_bonus_penalty' => ['sometimes', 'nullable', 'string', 'max:100'],
        ]);

        $oldValues = $centre->only(array_keys($validated));
        $centre->update($validated);

        AuditLogger::log('centres', 'update_settings', $centre->id, $oldValues, $centre->only(array_keys($validated)), $centre->id);

        return redirect()->route('centres.show', $centre)
            ->with('success', 'Centre settings updated successfully.');
    }

    public function addUser(Request $request, Centre $centre): RedirectResponse
    {
        if ($centre->availableSlots() <= 0) {
            return redirect()->route('centres.show', $centre)
                ->with('error', "User limit ({$centre->user_limit}) reached for this centre.");
        }

        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'role_id' => ['required', 'exists:roles,id'],
        ]);

        $exists = CentreUser::where('centre_id', $centre->id)
            ->where('user_id', $validated['user_id'])
            ->exists();

        if ($exists) {
            return redirect()->route('centres.show', $centre)
                ->with('error', 'User is already assigned to this centre.');
        }

        $centreUser = CentreUser::create([
            'centre_id' => $centre->id,
            'user_id' => $validated['user_id'],
            'role_id' => $validated['role_id'],
            'is_active' => true,
        ]);

        AuditLogger::log('centres', 'assign_user', $centre->id, null, $centreUser->toArray(), $centre->id);

        return redirect()->route('centres.show', $centre)
            ->with('success', 'User added to centre successfully.');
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

    public function destroy(Centre $centre): RedirectResponse
    {
        $oldValues = $centre->toArray();
        $centre->delete();

        AuditLogger::log('centres', 'delete', $centre->id, $oldValues, null, $centre->id);

        return redirect()->route('centres.index')
            ->with('success', 'Centre deleted successfully.');
    }
}
