<?php

use App\Models\Event;
use App\Models\Guest;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');

    Event::factory()->create();
    $this->admin = User::factory()->admin()->create();
    $this->officer = User::factory()->officer()->create();
    $this->guest = Guest::factory()->create();
});

test('admin pages render successfully', function (string $routeName) {
    $this->actingAs($this->admin)
        ->get(route($routeName))
        ->assertOk();
})->with([
    'dashboard' => 'admin.dashboard',
    'guests' => 'admin.guests.index',
    'invitations' => 'admin.invitations.index',
    'email logs' => 'admin.email-logs.index',
    'officers' => 'admin.officers.index',
    'event settings' => 'admin.event.edit',
    'reports' => 'admin.reports.index',
    'activity' => 'admin.activity.index',
    'scan' => 'admin.scan.index',
]);

test('officer pages render successfully', function (string $routeName) {
    $this->actingAs($this->officer)
        ->get(route($routeName))
        ->assertOk();
})->with([
    'dashboard' => 'officer.dashboard',
    'history' => 'officer.history.index',
    'scan' => 'officer.scan.index',
]);

test('the personal invitation page renders the guest name', function () {
    $this->get(route('invitation.show', $this->guest->invitation->token))
        ->assertOk()
        ->assertSee($this->guest->name);
});
