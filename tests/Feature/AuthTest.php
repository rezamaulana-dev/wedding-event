<?php

use App\Models\Event;
use App\Models\User;

beforeEach(function () {
    Event::factory()->create();
});

test('guests are redirected from protected dashboards', function () {
    $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    $this->get(route('officer.dashboard'))->assertRedirect(route('login'));
});

test('officers cannot access admin routes', function () {
    $officer = User::factory()->officer()->create();

    $this->actingAs($officer)->get(route('admin.dashboard'))->assertForbidden();
    $this->actingAs($officer)->get(route('admin.guests.index'))->assertForbidden();
});

test('admins cannot access officer-only routes', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->get(route('officer.dashboard'))->assertForbidden();
});

test('active users are redirected to the dashboard for their role after login', function (string $factoryState, string $routeName) {
    $user = User::factory()->{$factoryState}()->create();

    $response = $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertRedirect(route($routeName));
    $this->assertAuthenticatedAs($user);
    expect($user->fresh()->last_login_at)->not->toBeNull();
})->with([
    'admin' => ['admin', 'admin.dashboard'],
    'officer' => ['officer', 'officer.dashboard'],
]);

test('inactive users cannot log in', function () {
    $user = User::factory()->officer()->create(['is_active' => false]);

    $response = $this->from(route('login'))->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('login'))
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});
