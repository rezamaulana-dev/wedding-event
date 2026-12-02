<?php

namespace Database\Seeders;

use App\Enums\AttendanceStatus;
use App\Enums\InvitationStatus;
use App\Enums\RsvpStatus;
use App\Enums\UserRole;
use App\Models\ActivityLog;
use App\Models\CheckIn;
use App\Models\EmailLog;
use App\Models\Event;
use App\Models\EventPhoto;
use App\Models\Guest;
use App\Models\Rsvp;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Storage::disk('public')->makeDirectory('event');

        $admin = User::create([
            'name' => 'Admin Wedding',
            'email' => 'admin@wedding.test',
            'password' => Hash::make('password'),
            'role' => UserRole::Admin,
            'is_active' => true,
            'last_login_at' => now()->subHours(2),
        ]);

        $officers = collect([
            ['name' => 'Petugas Utama', 'email' => 'petugas@wedding.test'],
            ['name' => 'Petugas Cadangan', 'email' => 'petugas2@wedding.test'],
        ])->map(fn (array $data): User => User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make('password'),
            'role' => UserRole::Officer,
            'is_active' => true,
            'last_login_at' => now()->subMinutes(45),
        ]));

        $event = Event::create([
            'groom_name' => 'Rangga Aditya Pratama',
            'groom_nickname' => 'Rangga',
            'bride_name' => 'Alya Putri Maharani',
            'bride_nickname' => 'Alya',
            'groom_parents' => 'Bapak H. Aditya Pratama & Ibu Hj. Siti Rahmawati',
            'bride_parents' => 'Bapak H. Mahardika Wijaya & Ibu Hj. Ratna Kusuma',
            'event_date' => now()->addMonths(2)->next('Saturday')->startOfDay(),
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
        ]);

        $this->createArtwork($event, 'event/main-photo.jpg', 1600, 1000, [231, 216, 193]);
        $this->createArtwork($event, 'event/groom-photo.jpg', 900, 1200, [214, 196, 168]);
        $this->createArtwork($event, 'event/bride-photo.jpg', 900, 1200, [224, 205, 178]);

        $event->update([
            'main_photo' => 'event/main-photo.jpg',
            'groom_photo' => 'event/groom-photo.jpg',
            'bride_photo' => 'event/bride-photo.jpg',
        ]);

        $captions = [
            'Langkah awal menuju selamanya',
            'Senyum di hari yang cerah',
            'Kebersamaan yang kami syukuri',
            'Momen sederhana penuh makna',
            'Janji yang kami jaga bersama',
            'Menanti hari bahagia',
        ];

        foreach ($captions as $index => $caption) {
            $path = 'event/gallery-'.($index + 1).'.jpg';
            $this->createArtwork($event, $path, 1200, 1200, [226, 210, 186]);

            EventPhoto::create([
                'event_id' => $event->id,
                'path' => $path,
                'caption' => $caption,
                'sort_order' => $index + 1,
            ]);
        }

        $names = [
            'Bapak Andi Wijaya', 'Ibu Sari Dewi', 'Keluarga Hartono', 'Bapak Budi Santoso',
            'Ibu Maya Lestari', 'Saudara Dimas Pratama', 'Keluarga Sutanto', 'Ibu Rina Marlina',
            'Bapak Agus Salim', 'Saudari Nadia Putri', 'Keluarga Wibowo', 'Bapak Joko Susilo',
            'Ibu Fitri Handayani', 'Saudara Rizky Ramadhan', 'Keluarga Nugroho', 'Ibu Ani Yuliani',
            'Bapak Hendra Gunawan', 'Saudari Intan Permata', 'Keluarga Santoso', 'Bapak Dedi Kurniawan',
            'Ibu Wulan Sari', 'Saudara Fajar Nugraha', 'Keluarga Saputra', 'Ibu Nia Ramadhani',
            'Bapak Eko Prasetyo', 'Saudari Putri Anggraini', 'Keluarga Hidayat', 'Bapak Bambang Sutrisno',
            'Ibu Lilis Suryani', 'Saudara Andre Wijaya', 'Keluarga Gunadi', 'Ibu Ratih Purwasih',
            'Bapak Sigit Purnomo', 'Saudari Melati Kusuma', 'Keluarga Iskandar', 'Bapak Yusuf Maulana',
        ];

        $messages = [
            'Selamat menempuh hidup baru, semoga menjadi keluarga yang sakinah, mawaddah, warahmah.',
            'Turut berbahagia atas pernikahan kalian. Semoga cinta selalu tumbuh setiap hari.',
            'Barakallahu lakuma wa baraka alaikuma wa jamaa bainakuma fii khair.',
            'Selamat ya! Semoga langgeng sampai kakek nenek.',
            'Congrats both of you, semoga makin kompak dan bahagia selalu.',
            'Doa terbaik untuk kalian berdua. Sampai jumpa di hari H!',
        ];

        $officerList = $officers->values();
        $attendedCount = 0;

        foreach ($names as $index => $name) {
            $isAttending = $index % 3 !== 2;
            $guest = Guest::create([
                'name' => $name,
                'email' => 'tamu'.($index + 1).'@wedding.test',
                'phone' => '08'.str_pad((string) (1300000000 + $index * 7311), 10, '0', STR_PAD_LEFT),
                'address' => 'Jl. Kenanga No. '.($index + 1).', Jakarta',
                'guest_count' => ($index % 4) + 1,
                'rsvp_status' => $index % 5 === 0 ? RsvpStatus::Pending : ($isAttending ? RsvpStatus::Attending : RsvpStatus::NotAttending),
                'attendance_status' => AttendanceStatus::NotAttended,
            ]);

            if ($guest->rsvp_status !== RsvpStatus::Pending) {
                Rsvp::create([
                    'guest_id' => $guest->id,
                    'status' => $guest->rsvp_status->value,
                    'attendee_count' => $guest->rsvp_status === RsvpStatus::Attending ? min(2, $guest->guest_count) : 0,
                    'message' => $messages[$index % count($messages)],
                ]);
            }

            $invitation = $guest->invitation;

            if ($index % 7 === 1) {
                $invitation->update(['status' => InvitationStatus::Cancelled]);
            } elseif ($index % 4 !== 3) {
                $invitation->update([
                    'status' => InvitationStatus::Sent,
                    'sent_at' => now()->subDays(10)->addMinutes($index * 7),
                ]);

                EmailLog::create([
                    'guest_id' => $guest->id,
                    'email' => $guest->email,
                    'subject' => 'Undangan Pernikahan '.$event->coupleNames(),
                    'status' => 'success',
                    'sent_at' => now()->subDays(10)->addMinutes($index * 7),
                ]);
            }

            if ($index % 11 === 5) {
                EmailLog::create([
                    'guest_id' => $guest->id,
                    'email' => $guest->email,
                    'subject' => 'Undangan Pernikahan '.$event->coupleNames(),
                    'status' => 'failed',
                    'error_message' => 'Connection could not be established with host mail.wedding.test: Connection refused.',
                    'sent_at' => now()->subDays(5),
                ]);
            }

            if ($index % 3 === 0 && $attendedCount < 12 && $invitation->status !== InvitationStatus::Cancelled) {
                $checkedInAt = now()->subDays($index % 3)->setTime(10 + ($index % 5), ($index * 13) % 60);
                $officer = $officerList[$attendedCount % $officerList->count()];

                CheckIn::create([
                    'guest_id' => $guest->id,
                    'invitation_id' => $invitation->id,
                    'officer_id' => $officer->id,
                    'checked_in_at' => $checkedInAt,
                ]);

                $guest->forceFill([
                    'attendance_status' => AttendanceStatus::Attended,
                    'checked_in_at' => $checkedInAt,
                ])->save();

                $this->createActivity([
                    'user_id' => $officer->id,
                    'action' => 'guest_checked_in',
                    'description' => 'Check-in tamu '.$guest->name.' oleh '.$officer->name.'.',
                    'subject_type' => Guest::class,
                    'subject_id' => $guest->id,
                    'ip_address' => '127.0.0.1',
                    'created_at' => $checkedInAt,
                ]);

                $attendedCount++;
            }
        }

        $this->createActivity([
            'user_id' => $admin->id,
            'action' => 'event_updated',
            'description' => 'Informasi pernikahan diperbarui.',
            'subject_type' => Event::class,
            'subject_id' => $event->id,
            'ip_address' => '127.0.0.1',
            'created_at' => now()->subHours(3),
        ]);

        $this->createActivity([
            'user_id' => $admin->id,
            'action' => 'invitation_sent',
            'description' => 'Undangan massal dikirim ke 25 tamu.',
            'subject_type' => Event::class,
            'subject_id' => $event->id,
            'ip_address' => '127.0.0.1',
            'created_at' => now()->subDays(10),
        ]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createActivity(array $attributes): void
    {
        $createdAt = $attributes['created_at'] ?? now();
        unset($attributes['created_at']);

        $log = ActivityLog::create($attributes);

        $log->forceFill(['created_at' => $createdAt])->saveQuietly();
    }

    /**
     * @param  array{0: int, 1: int, 2: int}  $baseColor
     */
    private function createArtwork(Event $event, string $path, int $width, int $height, array $baseColor): void
    {
        if (Storage::disk('public')->exists($path)) {
            return;
        }

        if (! function_exists('imagecreatetruecolor')) {
            return;
        }

        $image = imagecreatetruecolor($width, $height);

        [$r, $g, $b] = $baseColor;

        for ($y = 0; $y < $height; $y++) {
            $ratio = $y / max(1, $height - 1);
            $color = imagecolorallocate(
                $image,
                max(0, min(255, (int) round($r - $ratio * 38))),
                max(0, min(255, (int) round($g - $ratio * 34))),
                max(0, min(255, (int) round($b - $ratio * 28))),
            );
            imageline($image, 0, $y, $width, $y, $color);
        }

        $champagne = imagecolorallocate($image, 194, 161, 95);
        $light = imagecolorallocate($image, 247, 240, 228);

        foreach ([[0.2, 0.18, 0.28], [0.78, 0.72, 0.22], [0.5, 0.45, 0.12]] as [$cx, $cy, $size]) {
            $radius = (int) ($width * $size);
            imagefilledellipse(
                $image,
                (int) ($width * $cx),
                (int) ($height * $cy),
                $radius,
                $radius,
                imagecolorallocatealpha($image, 255, 252, 245, 112),
            );
        }

        imagerectangle($image, 26, 26, $width - 26, $height - 26, $champagne);
        imagefilledellipse($image, (int) ($width / 2), (int) ($height / 2), (int) ($width * 0.34), (int) ($width * 0.34), imagecolorallocatealpha($image, 255, 253, 248, 92));
        imagefilledellipse($image, (int) ($width / 2), (int) ($height / 2), (int) ($width * 0.18), (int) ($width * 0.18), imagecolorallocatealpha($image, 194, 161, 95, 70));

        imagefilledrectangle($image, (int) ($width / 2) - 1, (int) ($height * 0.2), (int) ($width / 2) + 1, (int) ($height * 0.8), $light);

        imagejpeg($image, Storage::disk('public')->path($path), 88);
        imagedestroy($image);
    }
}
