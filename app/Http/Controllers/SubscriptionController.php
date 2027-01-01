<?php

namespace App\Http\Controllers;

use App\Models\Labour;
use Illuminate\View\View;

class SubscriptionController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $tenant = $user->tenant;
        $employeeCount = $tenant
            ? Labour::where('tenant_id', $tenant->id)->count()
            : Labour::count();

        return view('subscription.index', compact('tenant', 'employeeCount'));
    }
}
