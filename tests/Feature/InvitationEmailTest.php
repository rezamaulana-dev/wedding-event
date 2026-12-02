<?php

use App\Enums\InvitationStatus;
use App\Mail\InvitationMail;
use App\Models\Event;
use App\Models\Guest;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    Mail::fake();
    Event::factory()->create();

    $this->admin = User::factory()->admin()->create();
});

test('an admin can email a personal invitation', function () {
    $guest = Guest::factory()->create(['email' => 'tamu@example.test']);

    $this->actingAs($this->admin)
        ->postJson(route('admin.invitations.send', $guest))
        ->assertOk()
        ->assertJsonPath('success', true);

    Mail::assertSent(InvitationMail::class, fn (InvitationMail $mail) => $mail->hasTo($guest->email));

    expect($guest->invitation->fresh()->status)->toBe(InvitationStatus::Sent);
    expect($guest->invitation->fresh()->sent_at)->not->toBeNull();

    $this->assertDatabaseHas('email_logs', [
        'guest_id' => $guest->id,
        'email' => $guest->email,
        'status' => 'success',
    ]);
});

test('a guest without an email records a failed delivery', function () {
    $guest = Guest::factory()->create(['email' => null]);

    $this->actingAs($this->admin)
        ->postJson(route('admin.invitations.send', $guest))
        ->assertStatus(422)
        ->assertJsonPath('success', false);

    Mail::assertNothingSent();

    expect($guest->invitation->fresh()->status)->toBe(InvitationStatus::Failed);

    $this->assertDatabaseHas('email_logs', [
        'guest_id' => $guest->id,
        'email' => '-',
        'status' => 'failed',
    ]);
});

test('an admin can send invitations in bulk', function () {
    $guests = Guest::factory()->count(2)->create();

    $this->actingAs($this->admin)
        ->postJson(route('admin.invitations.bulk-send'), [
            'ids' => $guests->pluck('id')->all(),
        ])
        ->assertOk()
        ->assertJsonPath('sent', 2)
        ->assertJsonPath('failed', 0);

    Mail::assertSent(InvitationMail::class, 2);
});
