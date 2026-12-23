<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') · {{ config('app.name', 'Restaurant') }}</title>
    <link href="{{ asset('frontend/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/css/admin.css') }}" rel="stylesheet">
</head>
<body class="admin-app">
    @php
        $adminUser = auth()->user();
        $adminRestaurant = $adminUser->restaurant;
        $adminBranch = $adminUser->branch
            ?? ($adminUser->defaultBranchId() ? \App\Models\Branch::query()->find($adminUser->defaultBranchId()) : null);
        $adminBranchName = $adminBranch?->name ?? 'No active branch';
    @endphp
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <a href="{{ route('admin.dashboard') }}" class="admin-brand">
                <span class="admin-brand-mark"><i class="fas fa-utensils"></i></span>
                <span>
                    <strong>{{ $adminRestaurant?->name ?? config('app.name', 'Restaurant') }}</strong>
                    <small>Admin workspace</small>
                </span>
            </a>

            <span class="admin-side-label">RESTAURANT</span>
            <div class="admin-store-card">
                <span class="admin-store-icon"><i class="fas fa-store"></i></span>
                <span>
                    <strong>{{ $adminRestaurant?->name ?? 'Restaurant' }}</strong>
                    <small>{{ $adminBranchName }}</small>
                </span>
            </div>

            <span class="admin-side-label">MANAGEMENT</span>
            <nav class="admin-nav" aria-label="Admin navigation">
                <a href="{{ route('admin.dashboard') }}" @class(['active' => request()->routeIs('admin.dashboard')])>
                    <i class="fas fa-chart-bar"></i> Dashboard
                </a>
                <a href="{{ route('admin.tables.index') }}" @class(['active' => request()->routeIs('admin.tables.*')])>
                    <i class="fas fa-chair"></i> Manage tables
                </a>
                <a href="{{ route('admin.orders.index') }}" @class(['active' => request()->routeIs('admin.orders.*')])>
                    <i class="fas fa-tasks"></i> Order line
                </a>
                <a href="{{ route('admin.menu.index') }}" @class(['active' => request()->routeIs('admin.menu.*')])>
                    <i class="fas fa-book-open"></i> Manage menu
                </a>
                <a href="{{ route('admin.menu.create') }}"
   class="{{ request()->routeIs('admin.menu.create') ? 'active' : '' }}">
    <i class="fas fa-plus"></i>
    <span>Add item</span>
</a>
                <a href="{{ route('admin.inventory.index') }}" @class(['active' => request()->routeIs('admin.inventory.*')])>
                    <i class="fas fa-boxes"></i> Inventory
                </a>
                <a href="{{ route('admin.users.index') }}" @class(['active' => request()->routeIs('admin.users.*')])>
                    <i class="fas fa-user-group"></i> Staff
                </a>
            </nav>

            <div class="admin-sidebar-bottom">
                <div class="admin-sidebar-user">
                    <span class="admin-user-avatar">{{ mb_strtoupper(mb_substr($adminUser->name, 0, 1)) }}</span>
                    <span>
                        <strong>{{ $adminUser->name }}</strong>
                        <small>{{ ucfirst($adminUser->role) }}</small>
                    </span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="admin-logout" type="submit">
                        <i class="fas fa-sign-out-alt"></i> Log out
                    </button>
                </form>
            </div>
        </aside>

        <div class="admin-workspace">
            <header class="admin-topbar">
                <div class="admin-breadcrumb">
                    <span>Admin</span>
                    <i class="fas fa-chevron-right"></i>
                    @yield('breadcrumb', 'Dashboard')
                </div>
                <div class="admin-topbar-user">
                    <span class="admin-user-avatar">{{ mb_strtoupper(mb_substr($adminUser->name, 0, 1)) }}</span>
                    <span>
                        <strong>{{ $adminUser->name }}</strong>
                        <small>{{ ucfirst($adminUser->role) }}</small>
                    </span>
                </div>
            </header>

            <main class="admin-main">
                @if (session('status'))
                    <div class="admin-status" role="status">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="admin-error-summary" role="alert">
                        <strong>Check the highlighted information:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
