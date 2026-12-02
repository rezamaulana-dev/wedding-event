<?php

use App\Enums\AttendanceStatus;
use App\Models\CheckIn;
use App\Models\Event;
use App\Models\Guest;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    Event::factory()->create();

    $this->admin = User::factory()->admin()->create();
    $this->officer = User::factory()->officer()->create();
});

test('the report page shows attendance data and officer names', function () {
    $guest = Guest::factory()->create(['name' => 'Keluarga Ahmad']);
    $guest->forceFill(['attendance_status' => AttendanceStatus::Attended])->save();

    CheckIn::create([
        'guest_id' => $guest->id,
        'invitation_id' => $guest->invitation->id,
        'officer_id' => $this->officer->id,
        'checked_in_at' => now(),
    ]);

    $this->actingAs($this->admin)
        ->get(route('admin.reports.index'))
        ->assertOk()
        ->assertSee('Keluarga Ahmad')
        ->assertSee($this->officer->name);
});

test('an admin can export filtered attendance data as csv', function () {
    $guest = Guest::factory()->create(['name' => 'Keluarga Ahmad']);
    $guest->forceFill(['attendance_status' => AttendanceStatus::Attended])->save();

    CheckIn::create([
        'guest_id' => $guest->id,
        'invitation_id' => $guest->invitation->id,
        'officer_id' => $this->officer->id,
        'checked_in_at' => now(),
    ]);

    $response = $this->actingAs($this->admin)
        ->get(route('admin.reports.export', ['attendance' => 'attended']));

    $response->assertOk()
        ->assertHeader('content-type', 'text/csv; charset=UTF-8');

    $content = $response->streamedContent();

    expect($content)
        ->toContain('Nama Tamu')
        ->toContain('Keluarga Ahmad')
        ->toContain($this->officer->name);
});
