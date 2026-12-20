<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $name = trim((string) config('admin.bootstrap_admin.name'));
        $email = strtolower(trim((string) config('admin.bootstrap_admin.email')));
        $password = (string) config('admin.bootstrap_admin.password');

        if ($name === '' && $email === '' && $password === '' && User::where('role', User::ROLE_ADMIN)->exists()) {
            $this->command?->info('A bootstrap administrator already exists; skipping admin seeding.');

            return;
        }

        if ($name === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL) || \strlen($password) < 12) {
            throw new RuntimeException(
                'Configure ADMIN_NAME, ADMIN_EMAIL, and an ADMIN_PASSWORD of at least 12 characters before seeding.',
            );
        }

        $admin = User::firstOrNew(['email' => $email]);

        if ($admin->exists && $admin->role !== User::ROLE_ADMIN) {
            throw new RuntimeException('The configured bootstrap admin email already belongs to a non-admin account.');
        }

        $admin->fill([
            'name' => $name,
            'password' => $password,
            'role' => User::ROLE_ADMIN,
        ])->save();
    }
}
