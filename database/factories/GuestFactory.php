<?php

namespace Database\Factories;

use App\Enums\AttendanceStatus;
use App\Enums\RsvpStatus;
use App\Models\Guest;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Guest>
 */
class GuestFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => '08'.fake()->numerify('##########'),
            'address' => fake()->address(),
            'guest_count' => fake()->numberBetween(1, 4),
            'rsvp_status' => RsvpStatus::Pending->value,
            'attendance_status' => AttendanceStatus::NotAttended->value,
        ];
    }

    public function attending(): static
    {
        return $this->state(fn (array $attributes): array => [
            'rsvp_status' => RsvpStatus::Attending->value,
        ]);
    }

    public function notAttending(): static
    {
        return $this->state(fn (array $attributes): array => [
            'rsvp_status' => RsvpStatus::NotAttending->value,
        ]);
    }
}
