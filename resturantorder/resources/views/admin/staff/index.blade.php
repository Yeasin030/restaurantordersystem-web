@extends('layouts.admin')

@section('title', 'Staff')
@section('breadcrumb', 'Staff')

@section('content')
<div class="admin-page">
    <header class="admin-page-heading">
        <div>
            <span class="admin-eyebrow">Team administration</span>
            <h1>Staff</h1>
            <p>Create and review team accounts for your restaurant branches.</p>
        </div>
        <span class="admin-count">{{ $users->count() }} staff members</span>
    </header>

    <div class="admin-users-grid">
        <section class="admin-panel">
            <div class="admin-panel-heading">
                <div><h2>Add staff member</h2><p>Assign a role and branch access.</p></div>
            </div>
            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf
                <div class="admin-users-form">
                    <div class="admin-field">
                        <label for="staff-name">Full name</label>
                        <input id="staff-name" class="admin-input" name="name" value="{{ old('name') }}" maxlength="120" required>
                        @error('name')<span class="admin-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="admin-field">
                        <label for="staff-email">Email address</label>
                        <input id="staff-email" class="admin-input" type="email" name="email" value="{{ old('email') }}" maxlength="190" required>
                        @error('email')<span class="admin-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="admin-field">
                        <label for="staff-phone">Phone</label>
                        <input id="staff-phone" class="admin-input" name="phone" value="{{ old('phone') }}" maxlength="30">
                    </div>
                    <div class="admin-field">
                        <label for="staff-role">Account role</label>
                        <select id="staff-role" class="admin-input" name="role" required>
                            @foreach ($allowedRoles as $role)
                                <option value="{{ $role }}" @selected(old('role', $allowedRoles[0] ?? '') === $role)>{{ ucfirst($role) }}</option>
                            @endforeach
                        </select>
                        @error('role')<span class="admin-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="admin-field">
                        <label for="staff-branch">Branch</label>
                        <select id="staff-branch" class="admin-input" name="branch_id" required>
                            @foreach ($branches as $branch)
                                <option value="{{ $branch->id }}" @selected(old('branch_id') == $branch->id)>{{ $branch->name }}</option>
                            @endforeach
                        </select>
                        @error('branch_id')<span class="admin-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="admin-field">
                        <label for="staff-password">Temporary password</label>
                        <input id="staff-password" class="admin-input" type="password" name="password" autocomplete="new-password" required>
                        @error('password')<span class="admin-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="admin-field">
                        <label for="staff-password-confirmation">Confirm password</label>
                        <input id="staff-password-confirmation" class="admin-input" type="password" name="password_confirmation" autocomplete="new-password" required>
                    </div>
                </div>
                <div class="admin-form-actions">
                    <button class="admin-button" type="submit"><i class="fas fa-user-plus"></i> Create staff account</button>
                </div>
            </form>
        </section>

        <section class="admin-panel admin-users-list">
            <div class="admin-panel-heading">
                <div><h2>Staff directory</h2><p>Users and access roles in your restaurant.</p></div>
            </div>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead><tr><th>Name</th><th>Email</th><th>Branch</th><th>Role</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td><strong>{{ $user->name }}</strong><small>#{{ $user->id }}</small></td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->branch?->name ?? 'All branches' }}</td>
                            <td><span class="admin-role-badge {{ $user->role }}">{{ ucfirst($user->role) }}</span></td>
                            <td>{{ $user->is_active ? 'Active' : 'Inactive' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="admin-empty">No staff accounts yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
@endsection
