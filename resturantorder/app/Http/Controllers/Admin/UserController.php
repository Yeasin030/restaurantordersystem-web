<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(): View
    {
        $admin = request()->user();

        return view('admin.staff.index', [
            'users' => User::query()
                ->where('restaurant_id', $admin->restaurant_id)
                ->whereIn('role', [User::ROLE_OWNER, User::ROLE_MANAGER, User::ROLE_WAITER, User::ROLE_KITCHEN, User::ROLE_CASHIER])
                ->when($admin->branch_id, fn ($query) => $query->where('branch_id', $admin->branch_id))
                ->with('branch:id,name')
                ->orderBy('role')
                ->orderBy('name')
                ->get(),
            'branches' => Branch::query()
                ->where('restaurant_id', $admin->restaurant_id)
                ->whereIn('id', $admin->accessibleBranchIds())
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name']),
            'allowedRoles' => $admin->role === User::ROLE_OWNER
                ? [User::ROLE_MANAGER, User::ROLE_WAITER, User::ROLE_KITCHEN, User::ROLE_CASHIER]
                : [User::ROLE_WAITER, User::ROLE_KITCHEN, User::ROLE_CASHIER],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $admin = $request->user();
        $allowedRoles = $admin->role === User::ROLE_OWNER
            ? [User::ROLE_MANAGER, User::ROLE_WAITER, User::ROLE_KITCHEN, User::ROLE_CASHIER]
            : [User::ROLE_WAITER, User::ROLE_KITCHEN, User::ROLE_CASHIER];

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:190', 'unique:users,email', 'unique:customers,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'role' => ['required', Rule::in($allowedRoles)],
            'branch_id' => [
                'required',
                'integer',
                Rule::exists('branches', 'id')
                    ->where('restaurant_id', $admin->restaurant_id)
                    ->whereIn('id', $admin->accessibleBranchIds()),
            ],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        User::query()->create([
            ...$validated,
            'restaurant_id' => $admin->restaurant_id,
            'password' => Hash::make($validated['password']),
            'is_active' => true,
        ]);

        return redirect()->route('admin.users.index')->with('status', 'Staff account created successfully.');
    }
}
