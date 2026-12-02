<?php

namespace App\Services;

use App\Enums\AttendanceStatus;
use App\Models\CheckIn;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckInService
{
    public function __construct(private readonly ActivityLogger $activityLogger) {}

    /**
     * @return array{state: string, message: string, invitation?: Invitation, guest?: Guest, check_in?: CheckIn}
     */
    public function validate(string $rawToken): array
    {
        $invitation = $this->findInvitation($rawToken);

        if (! $invitation) {
            return ['state' => 'invalid', 'message' => 'Token QR tidak terdaftar pada sistem.'];
        }

        return $this->describe($invitation);
    }

    /**
     * @return array{state: string, message: string, invitation?: Invitation, guest?: Guest, check_in?: CheckIn}
     */
    public function checkIn(string $rawToken, User $officer): array
    {
        $token = $this->normalizeToken($rawToken);

        if ($token === null) {
            return ['state' => 'invalid', 'message' => 'Format token undangan tidak valid.'];
        }

        try {
            return DB::transaction(function () use ($token, $officer): array {
                /** @var Invitation|null $invitation */
                $invitation = Invitation::query()
                    ->where('token', $token)
                    ->lockForUpdate()
                    ->first();

                if (! $invitation) {
                    return ['state' => 'invalid', 'message' => 'Token QR tidak terdaftar pada sistem.'];
                }

                $invitation->load(['guest', 'checkIn.officer']);

                if ($invitation->isCancelled()) {
                    return ['state' => 'inactive', 'message' => 'Undangan ini telah dibatalkan oleh admin.', 'invitation' => $invitation, 'guest' => $invitation->guest];
                }

                if ($invitation->isExpired()) {
                    return ['state' => 'inactive', 'message' => 'Undangan ini sudah kedaluwarsa.', 'invitation' => $invitation, 'guest' => $invitation->guest];
                }

                $guest = $invitation->guest;

                $existingCheckIn = CheckIn::query()
                    ->where('invitation_id', $invitation->id)
                    ->lockForUpdate()
                    ->first();

                if ($existingCheckIn || $guest->hasCheckedIn()) {
                    return $this->alreadyCheckedIn($invitation, $existingCheckIn);
                }

                $checkedInAt = now();

                $checkIn = CheckIn::create([
                    'guest_id' => $guest->id,
                    'invitation_id' => $invitation->id,
                    'officer_id' => $officer->id,
                    'checked_in_at' => $checkedInAt,
                ]);

                $guest->forceFill([
                    'attendance_status' => AttendanceStatus::Attended,
                    'checked_in_at' => $checkedInAt,
                ])->save();

                $this->activityLogger->log(
                    'guest_checked_in',
                    'Check-in tamu '.$guest->name.' oleh '.$officer->name.'.',
                    $guest,
                    $officer,
                );

                $checkIn->setRelation('officer', $officer);
                $invitation->setRelation('checkIn', $checkIn);

                return [
                    'state' => 'checked_in',
                    'message' => 'Check-in berhasil. Selamat datang, '.$guest->name.'!',
                    'invitation' => $invitation,
                    'guest' => $guest,
                    'check_in' => $checkIn,
                ];
            });
        } catch (QueryException $exception) {
            report($exception);

            $invitation = $this->findInvitation($rawToken);

            if ($invitation) {
                return $this->alreadyCheckedIn($invitation, $invitation->checkIn);
            }

            return ['state' => 'invalid', 'message' => 'QR tidak dapat diproses. Silakan coba lagi.'];
        }
    }

    /**
     * @return array{state: string, message: string, invitation: Invitation, guest: Guest, check_in?: CheckIn}
     */
    private function describe(Invitation $invitation): array
    {
        $invitation->load(['guest.rsvp', 'checkIn.officer']);

        if ($invitation->isCancelled()) {
            return ['state' => 'inactive', 'message' => 'Undangan ini telah dibatalkan oleh admin.', 'invitation' => $invitation, 'guest' => $invitation->guest];
        }

        if ($invitation->isExpired()) {
            return ['state' => 'inactive', 'message' => 'Undangan ini sudah kedaluwarsa.', 'invitation' => $invitation, 'guest' => $invitation->guest];
        }

        if ($invitation->checkIn) {
            return $this->alreadyCheckedIn($invitation, $invitation->checkIn);
        }

        return [
            'state' => 'valid',
            'message' => 'Undangan valid dan belum digunakan.',
            'invitation' => $invitation,
            'guest' => $invitation->guest,
        ];
    }

    /**
     * @return array{state: string, message: string, invitation: Invitation, guest: Guest, check_in: CheckIn}
     */
    private function alreadyCheckedIn(Invitation $invitation, ?CheckIn $checkIn): array
    {
        $invitation->load(['guest', 'checkIn.officer']);
        $checkIn ??= $invitation->checkIn;

        return [
            'state' => 'already',
            'message' => 'Tamu ini sudah melakukan check-in sebelumnya.',
            'invitation' => $invitation,
            'guest' => $invitation->guest,
            'check_in' => $checkIn,
        ];
    }

    private function findInvitation(string $rawToken): ?Invitation
    {
        $token = $this->normalizeToken($rawToken);

        if ($token === null) {
            return null;
        }

        return Invitation::query()
            ->with(['guest.rsvp', 'checkIn.officer'])
            ->where('token', $token)
            ->first();
    }

    public function normalizeToken(string $rawToken): ?string
    {
        $value = trim($rawToken);

        if ($value === '') {
            return null;
        }

        if (str_contains($value, '/invitation/')) {
            $value = Str::afterLast($value, '/invitation/');
        }

        $value = preg_replace('/[?#].*$/', '', $value) ?? $value;
        $value = trim($value, '/');
        $value = preg_replace('/[^A-Za-z0-9]/', '', $value) ?? '';

        return strlen($value) === 64 ? $value : null;
    }
}
