<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CustomerAccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_register_and_is_not_created_as_an_admin(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Portfolio Customer',
            'email' => 'customer@example.com',
            'password' => 'strong-password',
            'password_confirmation' => 'strong-password',
        ]);

        $response->assertRedirect(route('account'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'customer@example.com',
            'is_admin' => false,
        ]);
    }

    public function test_customer_can_sign_in_and_sign_out(): void
    {
        $user = User::create([
            'name' => 'Existing Customer',
            'email' => 'existing@example.com',
            'password' => 'strong-password',
            'is_admin' => false,
        ]);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'strong-password',
        ])->assertRedirect(route('account'));

        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_administrator_credentials_are_not_accepted_by_customer_login(): void
    {
        $admin = User::create([
            'name' => 'Site Admin',
            'email' => 'admin@example.com',
            'password' => 'strong-password',
            'is_admin' => true,
        ]);

        $this->from(route('login'))->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'strong-password',
        ])->assertRedirect(route('login'))->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_account_page_requires_authentication(): void
    {
        $this->get(route('account'))->assertRedirect(route('login'));
    }
}
