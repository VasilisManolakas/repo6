<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\Tenant;

class TenantController extends Controller
{
    public function index()
    {
        $tenant = app('currentTenant');

        return view('tenants.index', ['tenant' => $tenant]);
    }

    public function invites()
    {
        $invitations = Invitation::query()->latest()->get();

        return view('tenants.index', compact('invitations'));
    }
}
