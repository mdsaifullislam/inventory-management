<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->seedAdmin();

        if ($this->demoMode()) {
            // Demo employee account for local evaluation (password: "password").
            User::firstOrCreate(
                ['email' => 'test@example.com'],
                [
                    'name' => 'Test User',
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );
        }

        $this->call(InventorySeeder::class);
    }

    /**
     * Demo accounts exist for local evaluation only. They are seeded in
     * the local/testing environments or when DEMO_MODE=true, and never
     * in production.
     */
    protected function demoMode(): bool
    {
        return config('app.env') !== 'production'
            && (config('app.demo_mode') || in_array(config('app.env'), ['local', 'testing'], true));
    }

    /**
     * Create the administrator account from config (ADMIN_EMAIL /
     * ADMIN_PASSWORD).
     *
     * Idempotent: re-running the seeder never resets an existing admin's
     * password, so a changed production password survives re-seeds.
     *
     * Production guard: creating a new admin in production requires an
     * explicitly configured ADMIN_PASSWORD — there is no default to fall
     * back to, so a real deployment can never end up with a published
     * credential. Outside production the local-demo password is used.
     */
    protected function seedAdmin(): void
    {
        $admin = User::firstOrNew(['email' => config('app.admin_email')]);

        if (! $admin->exists) {
            $password = config('app.admin_password');

            if (config('app.env') === 'production' && (empty($password) || $password === 'password')) {
                throw new RuntimeException(
                    'Refusing to seed an administrator in production without a strong ADMIN_PASSWORD. '
                    .'Set ADMIN_PASSWORD in .env (and run "php artisan config:clear" if config is cached), then re-run "php artisan db:seed".'
                );
            }

            $admin->forceFill([
                'name' => config('app.admin_name'),
                'password' => Hash::make($password ?: 'password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ])->save();

            return;
        }

        // Account already exists: only make sure it can administer.
        // The password is deliberately left untouched.
        if ($admin->role !== 'admin') {
            $admin->forceFill(['role' => 'admin'])->save();
        }
    }
}
