<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CentreController;
use App\Http\Controllers\CentreFeatureController;
use App\Http\Controllers\CentreSwitchController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FarmerController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\PermissionMatrixController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

    Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotForm'])->name('password.forgot');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'directReset'])->name('password.direct-reset');

    Route::get('/reset-password', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset.form');
    Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])->name('password.reset.submit');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/collections/lookup-farmer', [CollectionController::class, 'lookupFarmer'])->name('collections.lookup-farmer');
    Route::get('/collections/adjustment', [CollectionController::class, 'adjustment'])->name('collections.adjustment');
    Route::get('/collections/import', [CollectionController::class, 'import'])->name('collections.import');
    Route::post('/collections/update-rate', [CollectionController::class, 'updateRate'])->name('collections.update-rate');
    Route::resource('collections', CollectionController::class)->except(['show', 'destroy']);
    Route::resource('farmers', FarmerController::class);
    Route::patch('/farmers/{farmer}/extra', [FarmerController::class, 'updateExtra'])->name('farmers.update-extra');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::post('/switch-centre', [CentreSwitchController::class, 'switch'])->name('centres.switch');

    // Step 1: Organization Master
    Route::prefix('organizations')->name('organizations.')->group(function () {
        Route::get('/', [OrganizationController::class, 'index'])->middleware('permission:organizations,view')->name('index');
        Route::get('/create', [OrganizationController::class, 'create'])->middleware('permission:organizations,add')->name('create');
        Route::post('/', [OrganizationController::class, 'store'])->middleware('permission:organizations,add')->name('store');
        Route::get('/{organization}/edit', [OrganizationController::class, 'edit'])->middleware('permission:organizations,edit')->name('edit');
        Route::put('/{organization}', [OrganizationController::class, 'update'])->middleware('permission:organizations,edit')->name('update');
        Route::delete('/{organization}', [OrganizationController::class, 'destroy'])->middleware('permission:organizations,delete')->name('destroy');
    });

    // Step 2: Centre Master
    Route::prefix('centres')->name('centres.')->group(function () {
        Route::get('/', [CentreController::class, 'index'])->middleware('permission:centres,view')->name('index');
        Route::get('/create', [CentreController::class, 'create'])->middleware('permission:centres,add')->name('create');
        Route::post('/', [CentreController::class, 'store'])->middleware('permission:centres,add')->name('store');
        Route::get('/{centre}', [CentreController::class, 'show'])->middleware('permission:centres,view')->name('show');
        Route::get('/{centre}/edit', [CentreController::class, 'edit'])->middleware('permission:centres,edit')->name('edit');
        Route::put('/{centre}', [CentreController::class, 'update'])->middleware('permission:centres,edit')->name('update');
        Route::patch('/{centre}/location', [CentreController::class, 'updateLocation'])->middleware('permission:centres,edit')->name('update-location');
        Route::patch('/{centre}/settings', [CentreController::class, 'updateSettings'])->middleware('permission:centres,edit')->name('update-settings');
        Route::post('/{centre}/users', [CentreController::class, 'addUser'])->middleware('permission:centres,edit')->name('users.store');
        Route::patch('/{centre}/toggle-status', [CentreController::class, 'toggleStatus'])->middleware('permission:centres,edit')->name('toggle-status');
        Route::delete('/{centre}', [CentreController::class, 'destroy'])->middleware('permission:centres,delete')->name('destroy');
    });

    // Step 3, 4, 7, 8: User Master & Centre Mapping & Deactivation
    Route::prefix('users')->name('users.')->middleware('feature:users')->group(function () {
        Route::get('/', [UserController::class, 'index'])->middleware('permission:users,view')->name('index');
        Route::get('/create', [UserController::class, 'create'])->middleware('permission:users,add')->name('create');
        Route::post('/', [UserController::class, 'store'])->middleware('permission:users,add')->name('store');
        Route::get('/{user}/edit', [UserController::class, 'edit'])->middleware('permission:users,edit')->name('edit');
        Route::put('/{user}', [UserController::class, 'update'])->middleware('permission:users,edit')->name('update');
        Route::delete('/{user}', [UserController::class, 'destroy'])->middleware('permission:users,delete')->name('destroy');
        Route::post('/{user}/reset-password', [UserController::class, 'resetPassword'])->middleware('permission:users,edit')->name('reset-password');
        Route::post('/{user}/centres/{centre}/deactivate', [UserController::class, 'deactivateFromCentre'])->middleware('permission:users,edit')->name('deactivate-centre');
        Route::post('/{user}/centres/{centre}/reactivate', [UserController::class, 'reactivateInCentre'])->middleware('permission:users,edit')->name('reactivate-centre');
    });

    // Step 5: Role Master
    Route::prefix('roles')->name('roles.')->middleware('feature:roles')->group(function () {
        Route::get('/', [RoleController::class, 'index'])->middleware('permission:roles,view')->name('index');
        Route::get('/create', [RoleController::class, 'create'])->middleware('permission:roles,add')->name('create');
        Route::post('/', [RoleController::class, 'store'])->middleware('permission:roles,add')->name('store');
        Route::get('/{role}/edit', [RoleController::class, 'edit'])->middleware('permission:roles,edit')->name('edit');
        Route::put('/{role}', [RoleController::class, 'update'])->middleware('permission:roles,edit')->name('update');
        Route::delete('/{role}', [RoleController::class, 'destroy'])->middleware('permission:roles,delete')->name('destroy');
    });

    // Step 6: Permission Matrix
    Route::prefix('permissions')->name('permissions.')->group(function () {
        Route::get('/', [PermissionMatrixController::class, 'index'])->middleware('permission:permissions,view')->name('index');
        Route::put('/{role}', [PermissionMatrixController::class, 'update'])->middleware('permission:permissions,edit')->name('update');
    });

    // Step 9: Centre Feature Configuration
    Route::prefix('centre-features')->name('centre-features.')->group(function () {
        Route::get('/', [CentreFeatureController::class, 'index'])->middleware('permission:centre_features,view')->name('index');
        Route::put('/{centre}', [CentreFeatureController::class, 'update'])->middleware('permission:centre_features,edit')->name('update');
    });

    // Step 10: Audit Log (Read-Only)
    Route::get('/audit-logs', [AuditLogController::class, 'index'])
        ->middleware(['feature:audit_logs', 'permission:audit_logs,view'])
        ->name('audit-logs.index');
});
