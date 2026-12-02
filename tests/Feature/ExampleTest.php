<?php

use App\Models\Event;

test('the public invitation renders the current event', function () {
    Event::factory()->create([
        'groom_name' => 'Rangga',
        'bride_name' => 'Alya',
    ]);

    $this->get('/')
        ->assertOk()
        ->assertSee('Rangga & Alya');
});
