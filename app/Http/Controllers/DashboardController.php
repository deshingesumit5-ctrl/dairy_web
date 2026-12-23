<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Centre;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $organization = Organization::first();

        return view('dashboard', [
            'user' => $user,
            'organization' => $organization,
            'centresCount' => Centre::count(),
            'activeUsersCount' => User::where('is_active', true)->count(),
            'auditLogsCount' => AuditLog::count(),
        ]);
    }
}
