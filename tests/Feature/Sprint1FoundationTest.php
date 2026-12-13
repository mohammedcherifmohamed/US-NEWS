<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Sprint1FoundationTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role = User::ROLE_ADMIN, string $status = User::STATUS_ACTIVE): User
    {
        return User::factory()->create([
            'role' => $role,
            'status' => $status,
            'password' => Hash::make('ValidPass123'),
        ]);
    }

    public function test_unauthenticated_user_is_redirected_to_login(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/users')->assertRedirect('/login');
        $this->get('/deliveries')->assertRedirect('/login');
    }

    public function test_active_user_can_login_and_logout_with_no_cache_headers(): void
    {
        $user = $this->createUser(User::ROLE_COMMERCIALE);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'ValidPass123',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticatedAs($user);

        $dashboard = $this->get('/');
        $dashboard->assertOk();
        $this->assertStringContainsString('no-store', $dashboard->headers->get('Cache-Control'));

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
        $this->get('/')->assertRedirect('/login');
    }

    public function test_wrong_password_shows_generic_error_and_locks_after_5_attempts(): void
    {
        $user = $this->createUser(User::ROLE_ADMIN);

        for ($i = 0; $i < 4; $i++) {
            $res = $this->post('/login', [
                'email' => $user->email,
                'password' => 'WrongPassword',
            ]);
            $res->assertSessionHasErrors('email');
            $this->assertGuest();
        }

        // 5th failed attempt locks the account
        $this->post('/login', [
            'email' => $user->email,
            'password' => 'WrongPassword',
        ])->assertSessionHasErrors('email');

        $user->refresh();
        $this->assertTrue($user->isLocked());

        // Even with the right password, login is refused while locked
        $this->post('/login', [
            'email' => $user->email,
            'password' => 'ValidPass123',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_deactivated_user_cannot_login(): void
    {
        $user = $this->createUser(User::ROLE_COMMERCIALE, User::STATUS_INACTIVE);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'ValidPass123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_role_permissions_are_enforced_on_server(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);
        $commerciale = $this->createUser(User::ROLE_COMMERCIALE);
        $livreur = $this->createUser(User::ROLE_LIVREUR);

        // Admin sees all including /users
        $this->actingAs($admin)->get('/users')->assertOk();
        $this->actingAs($admin)->get('/')->assertOk();

        // Commerciale cannot access /users (403)
        $this->actingAs($commerciale)->get('/users')->assertForbidden();
        $this->actingAs($commerciale)->post('/users', [])->assertForbidden();
        $this->actingAs($commerciale)->get('/')->assertOk();

        // Livreur can only access /deliveries and /reports
        $this->actingAs($livreur)->get('/deliveries')->assertOk();
        $this->actingAs($livreur)->get('/reports')->assertOk();
        $this->actingAs($livreur)->get('/')->assertForbidden();
        $this->actingAs($livreur)->get('/hotels')->assertForbidden();
        $this->actingAs($livreur)->get('/invoices')->assertForbidden();
        $this->actingAs($livreur)->get('/users')->assertForbidden();
    }

    public function test_admin_user_management_and_password_rules(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);

        // Create user with valid data
        $this->actingAs($admin)->post('/users', [
            'name' => 'New User',
            'email' => 'newuser@yasratex.dz',
            'phone' => '0550112233',
            'role' => User::ROLE_COMMERCIALE,
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ])->assertRedirect('/users');

        $created = User::where('email', 'newuser@yasratex.dz')->firstOrFail();
        $this->assertTrue(Hash::check('Password123', $created->password));

        // Duplicate email is rejected
        $this->actingAs($admin)->post('/users', [
            'name' => 'Dup User',
            'email' => 'newuser@yasratex.dz',
            'role' => User::ROLE_COMMERCIALE,
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ])->assertSessionHasErrors('email');

        // Password shorter than 8 characters is rejected
        $this->actingAs($admin)->post('/users', [
            'name' => 'Short Pass',
            'email' => 'short@yasratex.dz',
            'role' => User::ROLE_COMMERCIALE,
            'password' => '1234567',
            'password_confirmation' => '1234567',
        ])->assertSessionHasErrors('password');

        // Deactivating a user revokes their sessions
        DB::table('sessions')->insert([
            'id' => 'test-session-id',
            'user_id' => $created->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'PHPUnit',
            'payload' => 'test',
            'last_activity' => time(),
        ]);

        $this->actingAs($admin)->patch("/users/{$created->id}/toggle-status")
            ->assertRedirect('/users');

        $created->refresh();
        $this->assertFalse($created->isActive());
        $this->assertDatabaseMissing('sessions', ['user_id' => $created->id]);
    }

    public function test_user_can_change_own_password(): void
    {
        $user = $this->createUser(User::ROLE_LIVREUR);

        $this->actingAs($user)->put('/account/password', [
            'current_password' => 'ValidPass123',
            'password' => 'NewValidPass123',
            'password_confirmation' => 'NewValidPass123',
        ])->assertRedirect('/account/password');

        $user->refresh();
        $this->assertTrue(Hash::check('NewValidPass123', $user->password));
    }
}
