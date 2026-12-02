<?php

use App\Enums\AttendanceStatus;
use App\Enums\InvitationStatus;
use App\Models\CheckIn;
use App\Models\Event;
use App\Models\Guest;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    Event::factory()->create();

    $this->officer = User::factory()->officer()->create();
});

test('a usable invitation validates as ready for check-in', function () {
    $guest = Guest::factory()->create();

    $this->actingAs($this->officer)
        ->postJson(route('checkin.validate'), ['token' => $guest->invitation->token])
        ->assertOk()
        ->assertJsonPath('state', 'valid')
        ->assertJsonPath('stats.total_guests', 1);
});

test('checking in is transactional and cannot be repeated', function () {
    $guest = Guest::factory()->create(['guest_count' => 2]);

    $this->actingAs($this->officer)
        ->postJson(route('checkin.store'), [
            'token' => route('invitation.show', $guest->invitation->token),
        ])
        ->assertOk()
        ->assertJsonPath('state', 'checked_in');

    expect($guest->fresh()->attendance_status)->toBe(AttendanceStatus::Attended);

    $this->assertDatabaseHas('check_ins', [
        'guest_id' => $guest->id,
        'invitation_id' => $guest->invitation->id,
        'officer_id' => $this->officer->id,
    ]);

    $this->actingAs($this->officer)
        ->postJson(route('checkin.store'), ['token' => $guest->invitation->token])
        ->assertOk()
        ->assertJsonPath('state', 'already');

    expect(CheckIn::query()->count())->toBe(1);
});

test('invalid cancelled and expired invitations are rejected', function () {
    $invalidResponse = $this->actingAs($this->officer)
        ->postJson(route('checkin.store'), ['token' => str_repeat('x', 64)]);

    $invalidResponse->assertStatus(422)
        ->assertJsonPath('state', 'invalid');

    $cancelledGuest = Guest::factory()->create();
    $cancelledGuest->invitation->update(['status' => InvitationStatus::Cancelled]);

    $this->actingAs($this->officer)
        ->postJson(route('checkin.store'), ['token' => $cancelledGuest->invitation->token])
        ->assertStatus(422)
        ->assertJsonPath('state', 'inactive');

    $expiredGuest = Guest::factory()->create();
    $expiredGuest->invitation->update(['expires_at' => now()->subMinute()]);

    $this->actingAs($this->officer)
        ->postJson(route('checkin.store'), ['token' => $expiredGuest->invitation->token])
        ->assertStatus(422)
        ->assertJsonPath('state', 'inactive');

    expect(CheckIn::query()->count())->toBe(0);
});
