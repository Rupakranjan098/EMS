<?php

namespace Database\Seeders;

use App\Models\Labour;
use App\Models\Project;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $superRole = Role::updateOrCreate(
            ['name' => 'super_admin'],
            [
                'display_name' => 'Super Admin',
                'description' => 'SaaS platform owner with full access to all tenants, plans, and system.',
                'permissions' => ['*'],
            ]
        );

        $tenant = Tenant::updateOrCreate(
            ['slug' => 'apex-construction'],
            [
                'name' => 'Apex Construction & Labour Co.',
                'plan' => 'enterprise',
                'status' => 'active',
                'max_employees' => 500,
            ]
        );

        User::whereNull('tenant_id')->update(['tenant_id' => $tenant->id]);
        Labour::whereNull('tenant_id')->update(['tenant_id' => $tenant->id]);
        Project::whereNull('tenant_id')->update(['tenant_id' => $tenant->id]);

        User::updateOrCreate(
            ['email' => 'superadmin@ams.local'],
            [
                'tenant_id' => null,
                'name' => 'SaaS Super Admin',
                'username' => 'superadmin',
                'phone' => '9999999999',
                'password' => Hash::make('password'),
                'role_id' => $superRole->id,
                'is_active' => true,
            ]
        );
    }
}
