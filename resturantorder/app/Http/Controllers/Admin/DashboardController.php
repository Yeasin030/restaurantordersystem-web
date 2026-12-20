<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $roleCounts = User::query()
            ->selectRaw('role, COUNT(*) as aggregate')
            ->groupBy('role')
            ->pluck('aggregate', 'role');

        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'total' => (int) $roleCounts->sum(),
                'users' => (int) $roleCounts->get(User::ROLE_USER, 0),
                'admins' => (int) $roleCounts->get(User::ROLE_ADMIN, 0),
                'kitchen' => (int) $roleCounts->get(User::ROLE_KITCHEN, 0),
            ],
            'recentUsers' => User::query()
                ->select(['id', 'name', 'email', 'role', 'created_at'])
                ->latest()
                ->limit(6)
                ->get(),
        ]);
    }
}
