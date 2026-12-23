<?php

namespace App\Http\Controllers;

use App\Models\Centre;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CentreSwitchController extends Controller
{
    public function switch(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'centre_id' => ['required', 'integer', 'exists:centres,id'],
        ]);

        $user = $request->user();
        $centreId = (int) $validated['centre_id'];
        $centre = Centre::findOrFail($centreId);

        if ($centre->status !== 'active') {
            return back()->with('error', 'Cannot switch to an inactive Centre.');
        }

        if (! $user->isMainDairyAdmin()) {
            $hasAccess = $user->centreUsers()
                ->where('centre_id', $centreId)
                ->where('is_active', true)
                ->exists();

            if (! $hasAccess) {
                abort(403, 'You are not assigned to this Centre.');
            }
        }

        session(['active_centre_id' => $centreId]);
        AuditLogger::log('centres', 'switch_centre', $centreId, null, ['centre_id' => $centreId], $centreId);

        return back()->with('success', "Switched active Centre to {$centre->name}.");
    }
}
