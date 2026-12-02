<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\User;
use Database\Seeders\SunProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SunProjectSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_token_stays_small_with_the_full_catalog(): void
    {
        $this->seed(SunProjectSeeder::class);

        $token = User::where('username', 'admin')->firstOrFail()->issueToken();

        $this->assertLessThan(4096, strlen($token));
    }

    public function test_seeded_users_can_login_with_the_default_password(): void
    {
        $this->seed(SunProjectSeeder::class);

        foreach (['admin', 'supervisor', 'operator'] as $role) {
            $this->postJson('/api/auth/login', [
                'username' => $role,
                'password' => 'admin123',
            ])
                ->assertOk()
                ->assertJsonPath('data.user.roles.0.name', $role);
        }
    }

    public function test_seeded_admin_has_every_permission_and_operator_has_no_access_management(): void
    {
        $this->seed(SunProjectSeeder::class);

        $total = Permission::count();

        $admin = $this->postJson('/api/auth/login', ['username' => 'admin', 'password' => 'admin123']);
        $operator = $this->postJson('/api/auth/login', ['username' => 'operator', 'password' => 'admin123']);

        $this->assertCount($total, $admin->json('data.permissions'));
        $this->assertContains('product.read', $operator->json('data.permissions'));
        $this->assertNotContains('user.read', $operator->json('data.permissions'));
        $this->assertNotContains('handover.read_all', $operator->json('data.permissions'));
        $this->assertNotContains('role.read', $operator->json('data.permissions'));
    }
}
