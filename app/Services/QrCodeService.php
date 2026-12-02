<?php

namespace App\Services;

use App\Models\Invitation;
use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QRGdImagePNG;
use chillerlan\QRCode\Output\QRMarkupSVG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Support\Facades\Storage;
use Throwable;

class QrCodeService
{
    public function payload(Invitation $invitation): string
    {
        return $invitation->publicUrl();
    }

    public function generate(Invitation $invitation, bool $force = false): ?string
    {
        $path = 'qrcodes/invitation-'.$invitation->id.'.png';

        if (! $force && Storage::disk('public')->exists($path)) {
            return $path;
        }

        try {
            $png = (new QRCode($this->pngOptions()))->render($this->payload($invitation));

            Storage::disk('public')->put($path, (string) $png);

            if ($invitation->qr_code_path !== $path) {
                $invitation->forceFill(['qr_code_path' => $path])->saveQuietly();
            }

            return $path;
        } catch (Throwable $exception) {
            report($exception);

            return null;
        }
    }

    public function renderSvg(Invitation $invitation): ?string
    {
        try {
            return (string) (new QRCode($this->svgOptions()))->render($this->payload($invitation));
        } catch (Throwable $exception) {
            report($exception);

            return null;
        }
    }

    public function pngBinary(Invitation $invitation): ?string
    {
        $invitation->loadMissing('guest');

        if (! $invitation->guest) {
            return null;
        }

        if (! $invitation->qr_code_path) {
            $this->generate($invitation, force: true);
            $invitation->refresh();
        }

        if ($invitation->qr_code_path && Storage::disk('public')->exists($invitation->qr_code_path)) {
            return Storage::disk('public')->get($invitation->qr_code_path);
        }

        try {
            return (string) (new QRCode($this->pngOptions()))->render($this->payload($invitation));
        } catch (Throwable $exception) {
            report($exception);

            return null;
        }
    }

    private function pngOptions(): QROptions
    {
        return new QROptions([
            'outputInterface' => QRGdImagePNG::class,
            'outputBase64' => false,
            'eccLevel' => EccLevel::H,
            'scale' => 10,
            'quietzoneSize' => 2,
            'quality' => 9,
        ]);
    }

    private function svgOptions(): QROptions
    {
        return new QROptions([
            'outputInterface' => QRMarkupSVG::class,
            'outputBase64' => false,
            'eccLevel' => EccLevel::H,
            'scale' => 8,
            'quietzoneSize' => 2,
        ]);
    }
}
