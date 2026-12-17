<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class WorkshopFourTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_login_logout_and_default_role_work(): void
    {
        $email = Str::uuid().'@example.test';

        $this->post(route('register.submit'), [
            'name' => 'Workshop User',
            'email' => $email,
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'admin',
        ])->assertRedirect(route('courses.index'));

        $user = User::where('email', $email)->firstOrFail();
        $this->assertSame('user', $user->role);
        $this->assertTrue($this->app['hash']->check('Password123!', $user->password));

        $this->post(route('logout'), [])
            ->assertRedirect(route('login'))
            ->assertSessionMissing('_auth');

        $this->post(route('login.submit'), [
            'email' => $email,
            'password' => 'Password123!',
        ])->assertRedirect(route('courses.index'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_login_is_rejected(): void
    {
        $this->post(route('login.submit'), [
            'email' => 'missing@example.test',
            'password' => 'WrongPassword!',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_registration_validation_rejects_bad_input(): void
    {
        User::create([
            'name' => 'Existing User',
            'email' => 'existing@example.test',
            'password' => 'Password123!',
        ]);

        $this->post(route('register.submit'), [
            'name' => '',
            'email' => 'existing@example.test',
            'password' => 'short',
            'password_confirmation' => 'different',
        ])->assertSessionHasErrors(['name', 'email', 'password']);
    }

    public function test_protected_routes_require_authentication(): void
    {
        $this->get(route('courses.index'))->assertRedirect(route('login'));
        $this->get(route('students.index'))->assertRedirect(route('login'));
        $this->get(route('courses.create'))->assertRedirect(route('login'));
    }

    public function test_owner_isolation_and_admin_access_work(): void
    {
        $owner = User::create([
            'name' => 'Owner',
            'email' => 'owner@example.test',
            'password' => 'Password123!',
        ]);
        $other = User::create([
            'name' => 'Other',
            'email' => 'other@example.test',
            'password' => 'Password123!',
        ]);
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin-test@example.test',
            'password' => 'Password123!',
            'role' => 'admin',
        ]);

        $course = $owner->courses()->create([
            'name' => 'Owner Course',
            'description' => 'Private',
            'duration' => 4,
            'fee' => 100,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);

        $this->actingAs($other)
            ->get(route('courses.show', $course))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('courses.show', $course))
            ->assertOk()
            ->assertSee('Owner Course');

        $this->actingAs($owner)
            ->get(route('courses.index'))
            ->assertOk()
            ->assertSee('Owner Course');

        $this->actingAs($admin)
            ->get(route('courses.index'))
            ->assertOk()
            ->assertSee('Owner Course');
    }
}
