<?php

namespace App\Http\Controllers;

use App\Models\Centre;
use App\Models\CentreFeature;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CentreFeatureController extends Controller
{
    public const AVAILABLE_FEATURES = [
        'milk_collection' => 'Milk Collection',
        'billing' => 'Billing & Payments',
        'reports' => 'Reports & Analytics',
        'users' => 'User Management',
        'roles' => 'Role Management',
        'audit_logs' => 'Audit Log Viewing',
    ];

    public function index(Request $request): View
    {
        $centres = Centre::orderBy('name')->get();
        $selectedCentreId = $request->query('centre_id') ?? $centres->first()?->id;
        $selectedCentre = $selectedCentreId ? Centre::find($selectedCentreId) : null;

        $featureStates = [];
        if ($selectedCentre) {
            $existing = CentreFeature::where('centre_id', $selectedCentre->id)
                ->pluck('is_enabled', 'feature_key')
                ->all();

            foreach (self::AVAILABLE_FEATURES as $key => $label) {
                $featureStates[$key] = [
                    'name' => $label,
                    'is_enabled' => $existing[$key] ?? true,
                ];
            }
        }

        return view('centre_features.index', compact('centres', 'selectedCentre', 'featureStates'));
    }

    public function update(Request $request, Centre $centre): RedirectResponse
    {
        if (! $request->user()->isMainDairyAdmin()) {
            abort(403, 'Only Main Dairy Admin can configure Centre features.');
        }

        $enabledKeys = $request->input('features', []);

        foreach (self::AVAILABLE_FEATURES as $key => $label) {
            CentreFeature::updateOrCreate(
                ['centre_id' => $centre->id, 'feature_key' => $key],
                ['feature_name' => $label, 'is_enabled' => in_array($key, $enabledKeys, true)]
            );
        }

        AuditLogger::log('centre_features', 'update', $centre->id, null, ['enabled_features' => $enabledKeys], $centre->id);

        return redirect()->route('centre-features.index', ['centre_id' => $centre->id])
            ->with('success', "Feature configuration updated for {$centre->name}.");
    }
}
