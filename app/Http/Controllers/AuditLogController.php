<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Centre;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $module = trim((string) $request->query('module', ''));
        $action = trim((string) $request->query('action', ''));
        $centreId = $request->query('centre_id');

        $logs = AuditLog::with(['user', 'centre'])
            ->when(! $user->isMainDairyAdmin(), function ($q) use ($user) {
                $q->where('centre_id', $user->activeCentreId());
            })
            ->when($module !== '', fn ($q) => $q->where('module', $module))
            ->when($action !== '', fn ($q) => $q->where('action', $action))
            ->when($centreId, fn ($q) => $q->where('centre_id', $centreId))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $centres = Centre::orderBy('name')->get();
        $modules = AuditLog::select('module')->distinct()->pluck('module');

        return view('audit_logs.index', compact('logs', 'centres', 'modules', 'module', 'action', 'centreId'));
    }
}
