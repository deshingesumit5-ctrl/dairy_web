<?php

namespace App\Http\Controllers;

use App\Models\Farmer;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FarmerController extends Controller
{
    public function index(Request $request): View
    {
        $authUser = $request->user();
        $search = trim((string) $request->query('search', ''));
        $allowedSorts = ['farmer_code', 'first_name', 'name_english', 'vlc_name', 'status'];
        $sort = in_array($request->query('sort'), $allowedSorts, true) ? $request->query('sort') : 'id';
        $direction = $request->query('direction') === 'asc' ? 'asc' : 'desc';

        $baseQuery = Farmer::query()
            ->when(! $authUser->isMainDairyAdmin() && $authUser->activeCentreId(), function ($q) use ($authUser) {
                $q->where('centre_id', $authUser->activeCentreId());
            });

        $activeCount = (clone $baseQuery)->where('status', 'active')->count();
        $inactiveCount = (clone $baseQuery)->where('status', 'inactive')->count();
        $totalCount = $activeCount + $inactiveCount;

        $farmers = (clone $baseQuery)
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('farmer_code', 'like', "%{$search}%")
                        ->orWhere('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('name_english', 'like', "%{$search}%")
                        ->orWhere('phone_number', 'like', "%{$search}%")
                        ->orWhere('farmer_id_code', 'like', "%{$search}%");
                });
            })
            ->orderBy($sort, $direction)
            ->paginate(20)
            ->withQueryString();

        return view('farmers.index', compact(
            'farmers',
            'search',
            'sort',
            'direction',
            'activeCount',
            'inactiveCount',
            'totalCount'
        ));
    }

    public function create(): View
    {
        return view('farmers.form', ['farmer' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateFarmer($request);
        $validated['centre_id'] = session('active_centre_id') ?? $request->user()->activeCentreId();

        $farmer = Farmer::create($validated);

        AuditLogger::log('farmers', 'create', $farmer->id, null, $farmer->toArray(), $farmer->centre_id);

        return redirect()->route('farmers.index')
            ->with('success', 'Farmer added successfully.');
    }

    public function show(Farmer $farmer): View
    {
        return view('farmers.show', compact('farmer'));
    }

    public function edit(Farmer $farmer): View
    {
        return view('farmers.form', compact('farmer'));
    }

    public function update(Request $request, Farmer $farmer): RedirectResponse
    {
        $validated = $this->validateFarmer($request);
        $oldValues = $farmer->toArray();

        $farmer->update($validated);

        AuditLogger::log('farmers', 'update', $farmer->id, $oldValues, $farmer->fresh()->toArray(), $farmer->centre_id);

        return redirect()->route('farmers.show', $farmer)
            ->with('success', 'Farmer updated successfully.');
    }

    public function destroy(Farmer $farmer): RedirectResponse
    {
        $oldValues = $farmer->toArray();
        $farmer->delete();

        AuditLogger::log('farmers', 'delete', $farmer->id, $oldValues, null, $farmer->centre_id);

        return redirect()->route('farmers.index')
            ->with('success', 'Farmer deleted successfully.');
    }

    public function updateExtra(Request $request, Farmer $farmer): RedirectResponse
    {
        $validated = $request->validate([
            'etc_rate' => ['sometimes', 'nullable', 'string', 'max:50'],
            'commission_cow' => ['sometimes', 'nullable', 'string', 'max:50'],
            'commission_buffalo' => ['sometimes', 'nullable', 'string', 'max:50'],
            'anamat_cow' => ['sometimes', 'nullable', 'string', 'max:50'],
            'anamat_buffalo' => ['sometimes', 'nullable', 'string', 'max:50'],
            'transport' => ['sometimes', 'nullable', 'string', 'max:50'],
            'installment_type' => ['sometimes', 'nullable', 'in:Auto,DeductionOff,Fixed'],
        ]);

        $oldValues = $farmer->only(array_keys($validated));
        $farmer->update($validated);

        AuditLogger::log('farmers', 'update_extra', $farmer->id, $oldValues, $farmer->only(array_keys($validated)), $farmer->centre_id);

        return redirect()->route('farmers.show', $farmer)
            ->with('success', 'Extra information updated successfully.');
    }

    private function validateFarmer(Request $request): array
    {
        return $request->validate([
            'farmer_type' => ['required', 'in:Farmer,VLC'],
            'farmer_code' => ['required', 'string', 'max:50'],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'name_english' => ['nullable', 'string', 'max:255'],
            'phone_number' => ['nullable', 'digits:10'],
            'email' => ['nullable', 'email', 'max:255'],
            'gender' => ['required', 'in:Male,Female,Other'],
            'vlc_name' => ['nullable', 'string', 'max:255'],
            'milk_type' => ['required', Rule::in(config('dairy.milk_types'))],
            'cow_milk_rate' => ['required', 'string', 'max:100'],
            'buffalo_milk_rate' => ['required', 'string', 'max:100'],
            'bank_branch' => ['nullable', 'string', 'max:100'],
            'bank_name' => ['nullable', 'string', 'max:100'],
            'account_number' => ['nullable', 'string', 'max:50'],
            'ifsc_code' => ['nullable', 'string', 'max:30'],
            'fssai_code' => ['nullable', 'string', 'max:50'],
            'fssai_expiry_date' => ['nullable', 'date'],
            'aadhar_number' => ['nullable', 'string', 'max:20'],
            'farmer_id_code' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'in:active,inactive'],
            'etc_rate' => ['nullable', 'string', 'max:50'],
            'commission_cow' => ['nullable', 'string', 'max:50'],
            'commission_buffalo' => ['nullable', 'string', 'max:50'],
            'anamat_cow' => ['nullable', 'string', 'max:50'],
            'anamat_buffalo' => ['nullable', 'string', 'max:50'],
            'transport' => ['nullable', 'string', 'max:50'],
            'installment_type' => ['nullable', 'in:Auto,DeductionOff,Fixed'],
        ]);
    }
}
