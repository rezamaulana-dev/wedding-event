<?php

use App\Enums\InvitationStatus;
use App\Models\Guest;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');

    $this->admin = User::factory()->admin()->create();
});

test('an admin can create a guest with a unique invitation token', function () {
    $response = $this->actingAs($this->admin)->postJson(route('admin.guests.store'), [
        'name' => 'Bapak Andi Wijaya',
        'email' => 'andi@example.test',
        'phone' => '0812-3456-7890',
        'address' => 'Jl. Mawar No. 1',
        'guest_count' => 4,
        'rsvp_status' => 'pending',
    ]);

    $response->assertCreated()
        ->assertJsonPath('guest.name', 'Bapak Andi Wijaya');

    $guest = Guest::query()->where('email', 'andi@example.test')->firstOrFail();

    expect($guest->invitation)->not->toBeNull()
        ->and($guest->invitation->token)->toHaveLength(64)
        ->and($guest->invitation->token)->not->toBe((string) $guest->id)
        ->and($guest->invitation->status)->toBe(InvitationStatus::Pending);

    $this->assertDatabaseHas('activity_logs', [
        'action' => 'guest_created',
        'subject_id' => $guest->id,
        'subject_type' => Guest::class,
    ]);
});

test('guest validation rejects duplicate emails and invalid contact details', function () {
    Guest::factory()->create(['email' => 'taken@example.test']);

    $response = $this->actingAs($this->admin)->postJson(route('admin.guests.store'), [
        'name' => 'Tamu Baru',
        'email' => 'taken@example.test',
        'phone' => 'telepon-tidak-valid',
        'guest_count' => 0,
    ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['email', 'phone', 'guest_count']);
});

test('an admin can update and delete a guest', function () {
    $guest = Guest::factory()->create([
        'name' => 'Nama Lama',
        'email' => 'lama@example.test',
    ]);

    $this->actingAs($this->admin)
        ->putJson(route('admin.guests.update', $guest), [
            'name' => 'Nama Baru',
            'email' => 'baru@example.test',
            'phone' => '081234567890',
            'address' => 'Jl. Baru No. 2',
            'guest_count' => 3,
            'rsvp_status' => 'attending',
        ])
        ->assertOk();

    expect($guest->fresh())
        ->name->toBe('Nama Baru')
        ->email->toBe('baru@example.test')
        ->guest_count->toBe(3);

    $this->actingAs($this->admin)
        ->deleteJson(route('admin.guests.destroy', $guest))
        ->assertOk();

    $this->assertDatabaseMissing('guests', ['id' => $guest->id]);
    $this->assertDatabaseMissing('invitations', ['guest_id' => $guest->id]);
});

test('guest search returns filtered ajax results', function () {
    Guest::factory()->create(['name' => 'Keluarga Ahmad']);
    Guest::factory()->create(['name' => 'Keluarga Budi']);

    $this->actingAs($this->admin)
        ->getJson(route('admin.guests.index', ['q' => 'Ahmad']))
        ->assertOk()
        ->assertJsonPath('total', 1)
        ->assertJsonStructure(['html', 'total', 'summary']);
});
