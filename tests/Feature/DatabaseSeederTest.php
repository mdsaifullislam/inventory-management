<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_an_admin_account(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', config('app.admin_email'))->first();

        $this->assertNotNull($admin);
        $this->assertTrue($admin->isAdmin());
        // No ADMIN_PASSWORD configured in tests: local-demo fallback.
        $this->assertTrue(Hash::check(config('app.admin_password') ?: 'password', $admin->password));
    }

    public function test_production_seeding_refuses_a_default_admin_password(): void
    {
        config(['app.env' => 'production', 'app.admin_password' => null]);

        try {
            $this->seed(DatabaseSeeder::class);
            $this->fail('Expected the seeder to refuse a default admin password in production.');
        } catch (\RuntimeException $e) {
            $this->assertStringContainsString('ADMIN_PASSWORD', $e->getMessage());
        }

        $this->assertNull(User::where('email', config('app.admin_email'))->first());
    }

    public function test_production_seeding_skips_the_demo_employee(): void
    {
        config([
            'app.env' => 'production',
            'app.admin_password' => 'a-strong-production-password',
            'app.demo_mode' => true,
        ]);

        $this->seed(DatabaseSeeder::class);

        $this->assertNotNull(User::where('email', config('app.admin_email'))->first());
        $this->assertNull(User::where('email', 'test@example.com')->first());
    }

    public function test_reseeding_does_not_reset_the_admin_password(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', config('app.admin_email'))->firstOrFail();
        $admin->forceFill(['password' => Hash::make('a-changed-password')])->save();

        $this->seed(DatabaseSeeder::class);

        $this->assertTrue(Hash::check('a-changed-password', $admin->fresh()->password));
        $this->assertSame(1, User::where('email', config('app.admin_email'))->count());
    }
}
