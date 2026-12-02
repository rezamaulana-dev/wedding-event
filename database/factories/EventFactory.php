<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'groom_name' => 'Rangga Aditya Pratama',
            'groom_nickname' => 'Rangga',
            'bride_name' => 'Alya Putri Maharani',
            'bride_nickname' => 'Alya',
            'groom_parents' => 'Bapak H. Aditya Pratama & Ibu Hj. Siti Rahmawati',
            'bride_parents' => 'Bapak H. Mahardika Wijaya & Ibu Hj. Ratna Kusuma',
            'event_date' => now()->addMonths(3)->startOfDay(),
            'akad_time' => '09:00:00',
            'reception_time' => '11:00:00',
            'venue' => 'The Grand Ballroom, Hotel Mulia',
            'address' => 'Jl. Asia Afrika No. 8, Senayan, Jakarta Pusat 10270',
            'maps_url' => 'https://maps.google.com/?q=Hotel+Mulia+Senayan+Jakarta',
            'description' => 'Dengan penuh rasa syukur, kami mengundang Bapak/Ibu/Saudara/i untuk hadir dan memberikan doa restu pada hari bahagia kami.',
            'bank_name' => 'BCA',
            'bank_account_number' => '1234567890',
            'bank_account_name' => 'Alya Putri Maharani',
            'gift_note' => 'Doa dan kehadiran Anda adalah hadiah terindah bagi kami. Namun jika ingin memberikan tanda kasih, dapat melalui rekening berikut.',
        ];
    }
}
