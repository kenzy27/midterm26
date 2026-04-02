<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_assigns_member_role(): void
    {
        Role::create([
            'name' => 'member',
            'permissions' => ['browse_books'],
        ]);

        $response = $this->post('/register', [
            'name' => 'New Member',
            'username' => 'newmember',
            'email' => 'newmember@example.com',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'username' => 'newmember',
        ]);
        $this->assertSame('member', auth()->user()->role->name);
    }

    public function test_invalid_username_shows_generic_error_message(): void
    {
        $response = $this->from('/login')->post('/login', [
            'username' => 'missing-user',
            'password' => 'Bad-password@1',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors([
            'username' => 'invalid username or password',
        ]);
    }

    public function test_invalid_password_shows_generic_error_message(): void
    {
        $role = Role::create([
            'name' => 'member',
            'permissions' => ['browse_books'],
        ]);

        User::create([
            'name' => 'Existing User',
            'username' => 'existing-user',
            'email' => 'existing@example.com',
            'password' => 'Password@123',
            'role_id' => $role->id,
        ]);

        $response = $this->from('/login')->post('/login', [
            'username' => 'existing-user',
            'password' => 'Wrong-password@1',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors([
            'username' => 'invalid username or password',
        ]);
    }

    public function test_login_shows_password_requirements_message_for_weak_password_input(): void
    {
        $response = $this->from('/login')->post('/login', [
            'username' => 'member',
            'password' => '12345678',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors([
            'password' => 'Password must be at least 8 characters and include a capital letter and a special character.',
        ]);
    }

    public function test_registration_shows_password_requirements_message_for_weak_password_input(): void
    {
        Role::create([
            'name' => 'member',
            'permissions' => ['browse_books'],
        ]);

        $response = $this->from('/register')->post('/register', [
            'name' => 'Weak Password User',
            'username' => 'weakuser',
            'email' => 'weak@example.com',
            'password' => '12345678',
            'password_confirmation' => '12345678',
        ]);

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors([
            'password' => 'Password must be at least 8 characters and include a capital letter and a special character.',
        ]);
    }
}
