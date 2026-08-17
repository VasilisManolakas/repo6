<?php

use App\Http\Controllers\TenantController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'tenant'])->group(function () {
    Route::get('/dashboard', [TenantController::class, 'index'])->name('tenant.dashboard');
    Route::get('/invitations', [TenantController::class, 'invites'])->name('tenant.invites');
});
