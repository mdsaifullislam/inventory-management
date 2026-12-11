<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->seedAdmin();

        // Demo employee account for local evaluation (password: "password").
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $this->call(InventorySeeder::class);
    }

    /**
     * Create the administrator account from config (ADMIN_EMAIL /
     * ADMIN_PASSWORD, local-demo defaults in config/app.php).
     *
     * Idempotent: re-running the seeder never resets an existing admin's
     * password, so a changed production password survives re-seeds.
     */
    protected function seedAdmin(): void
    {
        $admin = User::firstOrNew(['email' => config('app.admin_email')]);

        if (! $admin->exists) {
            $admin->forceFill([
                'name' => config('app.admin_name'),
                'password' => Hash::make(config('app.admin_password')),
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
