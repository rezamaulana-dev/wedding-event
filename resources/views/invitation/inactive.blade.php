<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Undangan Tidak Aktif — {{ $event->coupleNames() }}</title>
    @vite(['resources/css/app.css', 'resources/css/invitation.css'])
    @fonts
</head>
<body class="inv-body">
    <main class="inv-section inv-section--cream" style="min-height: 100svh; display: grid; place-items: center;">
        <div class="inv-shell inv-shell--narrow" style="text-align: center;">
            <span style="display: inline-grid; place-items: center; width: 64px; height: 64px; border-radius: 999px; border: 1px solid rgba(194, 161, 95, 0.5); color: #b4493f;">
                <i data-lucide="lock" class="h-6 w-6"></i>
            </span>
            <h1 class="inv-heading" style="margin-top: 1.5rem;">Undangan Tidak Aktif</h1>
            <p class="inv-subheading">
                Undangan untuk {{ $invitation->guest?->name ?? 'tamu' }} sudah tidak berlaku.
                Silakan hubungi admin atau keluarga mempelai untuk informasi lebih lanjut.
            </p>
            <p style="margin-top: 2rem; font-size: 0.75rem; letter-spacing: 0.25em; text-transform: uppercase; color: #8d7d6c;">
                {{ $event->coupleNames() }} · {{ $event->eventDateLabel() }}
            </p>
        </div>
    </main>
</body>
</html>
