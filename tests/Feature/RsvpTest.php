<?php

use App\Enums\InvitationStatus;
use App\Enums\RsvpStatus;
use App\Models\Guest;
use App\Models\Rsvp;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
});

test('a guest can submit and update an attending rsvp within the invited count', function () {
    $guest = Guest::factory()->create(['guest_count' => 3]);

    $this->postJson(route('invitation.rsvp', $guest->invitation->token), [
        'status' => 'attending',
        'attendee_count' => 3,
        'message' => 'Sampai jumpa di hari bahagia!',
    ])
        ->assertOk()
        ->assertJsonPath('rsvp.status', 'attending')
        ->assertJsonPath('rsvp.attendee_count', 3);

    expect($guest->fresh()->rsvp_status)->toBe(RsvpStatus::Attending);

    $this->postJson(route('invitation.rsvp', $guest->invitation->token), [
        'status' => 'attending',
        'attendee_count' => 2,
        'message' => 'Jumlah tamu diperbarui.',
    ])->assertOk();

    expect(Rsvp::query()->count())->toBe(1);

    $this->assertDatabaseHas('rsvps', [
        'guest_id' => $guest->id,
        'attendee_count' => 2,
    ]);
});

test('an rsvp cannot exceed the number of invited persons', function () {
    $guest = Guest::factory()->create(['guest_count' => 2]);

    $this->postJson(route('invitation.rsvp', $guest->invitation->token), [
        'status' => 'attending',
        'attendee_count' => 3,
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('attendee_count');

    $this->assertDatabaseMissing('rsvps', ['guest_id' => $guest->id]);
});

test('a not attending rsvp is stored with zero attendees', function () {
    $guest = Guest::factory()->create(['guest_count' => 3]);

    $this->postJson(route('invitation.rsvp', $guest->invitation->token), [
        'status' => 'not_attending',
        'attendee_count' => 3,
    ])
        ->assertOk()
        ->assertJsonPath('rsvp.attendee_count', 0);

    expect($guest->fresh()->rsvp_status)->toBe(RsvpStatus::NotAttending);
    $this->assertDatabaseHas('rsvps', [
        'guest_id' => $guest->id,
        'status' => 'not_attending',
        'attendee_count' => 0,
    ]);
});

test('cancelled invitations cannot receive an rsvp', function () {
    $guest = Guest::factory()->create();
    $guest->invitation->update(['status' => InvitationStatus::Cancelled]);

    $this->postJson(route('invitation.rsvp', $guest->invitation->token), [
        'status' => 'attending',
        'attendee_count' => 1,
    ])->assertStatus(410);

    $this->assertDatabaseMissing('rsvps', ['guest_id' => $guest->id]);
});
