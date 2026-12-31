<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SuperAdminController extends Controller
{
    public function index(): View
    {
        $tenants = Tenant::withCount(['users', 'labours', 'projects'])->orderByDesc('id')->get();
        $totalTenants = $tenants->count();
        $activeTenants = $tenants->where('status', 'active')->count();
        $totalUsers = User::count();

        return view('super-admin.index', compact('tenants', 'totalTenants', 'activeTenants', 'totalUsers'));
    }

    public function storeTenant(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'plan' => ['required', 'in:free,basic,pro'],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'admin_name' => ['required', 'string', 'max:255'],
            'admin_email' => ['required', 'email', 'unique:users,email'],
            'admin_password' => ['required', 'string', 'min:6'],
        ]);

        DB::transaction(function () use ($validated) {
            $maxEmployees = match ($validated['plan']) {
                'free' => 5,
                'basic' => 20,
                'pro' => 999999,
            };
            $slug = Str::slug($validated['company_name']) . '-' . Str::random(4);
            $tenant = Tenant::create([
                'name' => $validated['company_name'],
                'slug' => $slug,
                'plan' => $validated['plan'],
                'status' => 'active',
                'max_employees' => $maxEmployees,
                'starts_at' => $validated['starts_at'] ?? null,
                'expires_at' => $validated['expires_at'] ?? null,
            ]);

            $adminRole = Role::where('name', 'admin')->first();
            User::create([
                'tenant_id' => $tenant->id,
                'name' => $validated['admin_name'],
                'email' => $validated['admin_email'],
                'password' => Hash::make($validated['admin_password']),
                'role_id' => $adminRole?->id,
                'is_active' => true,
            ]);
        });

        return back()->with('success', 'New SaaS tenant and admin created successfully.');
    }

    public function updateTenant(Request $request, Tenant $tenant): RedirectResponse
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'plan' => ['required', 'in:free,basic,pro'],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ]);

        $maxEmployees = match ($validated['plan']) {
            'free' => 5,
            'basic' => 20,
            'pro' => 999999,
        };

        $tenant->update([
            'name' => $validated['company_name'],
            'plan' => $validated['plan'],
            'max_employees' => $maxEmployees,
            'starts_at' => $validated['starts_at'] ?? null,
            'expires_at' => $validated['expires_at'] ?? null,
        ]);

        return back()->with('success', "Tenant {$tenant->name} updated successfully.");
    }

    public function toggleTenant(Tenant $tenant): RedirectResponse
    {
        $tenant->update([
            'status' => $tenant->status === 'active' ? 'suspended' : 'active',
        ]);

        return back()->with('success', "Tenant {$tenant->name} is now {$tenant->status}.");
    }
}
