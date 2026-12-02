<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Undangan Pernikahan {{ $event->coupleNames() }}</title>
</head>
<body style="margin:0; padding:0; background-color:#f4ece0; font-family:'Segoe UI', Helvetica, Arial, sans-serif; color:#2b241e;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4ece0; padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px; background-color:#fffdf8; border:1px solid #e6dbc9; border-radius:12px; overflow:hidden;">
                    <tr>
                        <td style="background-color:#241f1a; padding:36px 32px; text-align:center;">
                            <p style="margin:0; font-size:11px; letter-spacing:5px; text-transform:uppercase; color:#c2a15f;">The Wedding Of</p>
                            <h1 style="margin:16px 0 0; font-family:Georgia, 'Times New Roman', serif; font-size:38px; line-height:1.1; font-weight:400; color:#f7f0e4;">
                                {{ $event->groomDisplayName() }} <span style="font-style:italic; color:#c2a15f;">&amp;</span> {{ $event->brideDisplayName() }}
                            </h1>
                            <p style="margin:14px 0 0; font-size:12px; letter-spacing:3px; text-transform:uppercase; color:#e6d5b2;">
                                {{ $event->eventDateLabel() }}
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:36px 32px 8px; text-align:center;">
                            <p style="margin:0; font-size:11px; letter-spacing:4px; text-transform:uppercase; color:#8d7d6c;">Kepada Bapak / Ibu / Saudara/i</p>
                            <p style="margin:10px 0 0; font-family:Georgia, 'Times New Roman', serif; font-size:26px; color:#2b241e;">{{ $guest->name }}</p>
                            @if ($guest->guest_count > 1)
                                <p style="margin:6px 0 0; font-size:12px; color:#8d7d6c;">Undangan berlaku untuk {{ $guest->guest_count }} orang</p>
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:20px 32px 0; text-align:center;">
                            <p style="margin:0; font-size:14px; line-height:1.8; color:#6c5845;">
                                Dengan penuh rasa syukur, kami mengundang Anda untuk hadir dan memberikan doa restu
                                pada hari bahagia kami.
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:24px 32px 0;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e6dbc9; border-radius:10px; background-color:#faf7f2;">
                                <tr>
                                    <td style="padding:20px 24px;">
                                        <p style="margin:0; font-size:10px; letter-spacing:3px; text-transform:uppercase; color:#c2a15f;">Akad Nikah</p>
                                        <p style="margin:6px 0 0; font-family:Georgia, 'Times New Roman', serif; font-size:20px; color:#2b241e;">
                                            {{ $event->akadTimeLabel() ? $event->akadTimeLabel().' WIB' : 'Segera diinformasikan' }}
                                        </p>
                                        <p style="margin:10px 0 0; font-size:10px; letter-spacing:3px; text-transform:uppercase; color:#c2a15f;">Resepsi</p>
                                        <p style="margin:6px 0 0; font-family:Georgia, 'Times New Roman', serif; font-size:20px; color:#2b241e;">
                                            {{ $event->receptionTimeLabel() ? $event->receptionTimeLabel().' WIB' : 'Segera diinformasikan' }}
                                        </p>
                                        <p style="margin:16px 0 0; font-size:13px; line-height:1.7; color:#6c5845;">
                                            <strong style="color:#2b241e;">{{ $event->venue ?: 'Lokasi acara' }}</strong><br>
                                            {{ $event->address }}
                                        </p>
                                        @if ($event->mapsLink())
                                            <p style="margin:12px 0 0;">
                                                <a href="{{ $event->mapsLink() }}" style="font-size:11px; letter-spacing:2px; text-transform:uppercase; color:#c2a15f; text-decoration:none;">
                                                    Lihat Lokasi &rarr;
                                                </a>
                                            </p>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:28px 32px 0; text-align:center;">
                            <a href="{{ $invitation->publicUrl() }}"
                               style="display:inline-block; padding:14px 34px; background-color:#c2a15f; color:#241f1a; font-size:12px; font-weight:600; letter-spacing:2px; text-transform:uppercase; text-decoration:none; border-radius:999px;">
                                Buka Undangan Digital
                            </a>
                            <p style="margin:12px 0 0; font-size:11px; word-break:break-all; color:#8d7d6c;">
                                {{ $invitation->publicUrl() }}
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:28px 32px 0; text-align:center;">
                            <div style="display:inline-block; padding:12px; border:1px solid #e6dbc9; border-radius:10px; background-color:#ffffff;">
                                @if ($qrPng)
                                    <img src="{{ $message->embedData($qrPng, 'invitation-'.$invitation->id.'.png', 'image/png') }}"
                                         width="180"
                                         height="180"
                                         alt="QR Code undangan {{ $guest->name }}"
                                         style="display:block; width:180px; height:180px;">
                                @endif
                            </div>
                            <p style="margin:12px 0 0; font-size:12px; line-height:1.7; color:#6c5845;">
                                Tunjukkan QR code ini kepada petugas penerimaan tamu saat tiba di lokasi acara.
                            </p>
                            <p style="margin:4px 0 0; font-size:11px; color:#8d7d6c;">Setiap QR hanya dapat digunakan satu kali.</p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:26px 32px 0; text-align:center;">
                            <p style="margin:0; font-size:13px; line-height:1.8; color:#6c5845;">
                                Mohon konfirmasi kehadiran Anda melalui halaman undangan sebelum hari acara.
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:32px; text-align:center;">
                            <div style="height:1px; background-color:#e6dbc9; margin-bottom:20px;"></div>
                            <p style="margin:0; font-family:Georgia, 'Times New Roman', serif; font-size:22px; font-style:italic; color:#6c5845;">
                                {{ $event->coupleNames() }}
                            </p>
                            <p style="margin:8px 0 0; font-size:10px; letter-spacing:3px; text-transform:uppercase; color:#8d7d6c;">
                                Terima kasih atas doa dan restunya
                            </p>
                        </td>
                    </tr>
                </table>

                <p style="margin:18px 0 0; font-size:10px; letter-spacing:2px; text-transform:uppercase; color:#a99a88;">
                    Email ini dikirim otomatis oleh Wedding Event Management System
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
