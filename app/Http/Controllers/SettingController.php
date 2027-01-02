<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = [
            'company_name' => Setting::getValue('company_name', 'Employee Management System'),
            'company_logo' => Setting::getValue('company_logo', ''),
            'default_weekly_off' => Setting::getValue('default_weekly_off', 'Sunday'),
            'default_daily_wage' => Setting::getValue('default_daily_wage', '600'),
            'symbol_P' => Setting::getValue('symbol_P', 'Present'),
            'symbol_A' => Setting::getValue('symbol_A', 'Absent'),
            'symbol_W' => Setting::getValue('symbol_W', 'Weekly Off'),
            'symbol_H' => Setting::getValue('symbol_H', 'Half Day'),
            'symbol_L' => Setting::getValue('symbol_L', 'Leave'),
        ];

        $users = User::with('role')->orderBy('id')->get();
        $roles = Role::all();

        return view('settings.index', compact('settings', 'users', 'roles'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'company_logo' => ['nullable', 'image', 'max:2048'],
            'default_weekly_off' => ['required', 'in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday'],
            'default_daily_wage' => ['required', 'numeric', 'min:0'],
            'symbol_P' => ['required', 'string', 'max:50'],
            'symbol_A' => ['required', 'string', 'max:50'],
            'symbol_W' => ['required', 'string', 'max:50'],
            'symbol_H' => ['required', 'string', 'max:50'],
            'symbol_L' => ['required', 'string', 'max:50'],
        ]);

        if ($request->hasFile('company_logo')) {
            $path = $request->file('company_logo')->store('logos', 'public');
            Setting::setValue('company_logo', $path);
        }

        foreach (['company_name', 'default_weekly_off', 'default_daily_wage', 'symbol_P', 'symbol_A', 'symbol_W', 'symbol_H', 'symbol_L'] as $key) {
            Setting::setValue($key, (string) $validated[$key]);
        }

        return back()->with('success', 'Settings updated successfully.');
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['nullable', 'string', 'max:100', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'role_id' => ['required', 'exists:roles,id'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'role_id' => $validated['role_id'],
            'password' => Hash::make($validated['password']),
            'is_active' => true,
        ]);

        return back()->with('success', 'User created successfully.');
    }

    public function toggleUser(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', "User {$user->name} status updated.");
    }
}
