<?php

use App\Modules\Auth\Models\User;

it('renders the login page', function (): void {
    $page = visit(route('login'));

    $page->assertSee('Log in to your account')
        ->assertSee('Enter your email and password below to log in')
        ->assertSee('Or continue with email')
        ->assertNoJavaScriptErrors();
});

it('may sign in from the login page', function (): void {
    $user = User::factory()->create();

    $page = visit(route('login'));

    $page->fill('email', $user->email)
        ->fill('password', 'password')
        ->click('@login-button')
        ->assertPathIs('/dashboard')
        ->assertSee('Welcome back')
        ->assertNoJavaScriptErrors();

    $this->assertAuthenticatedAs($user);
});
