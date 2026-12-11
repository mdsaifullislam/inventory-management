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
        $this->assertTrue(Hash::check(config('app.admin_password'), $admin->password));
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
