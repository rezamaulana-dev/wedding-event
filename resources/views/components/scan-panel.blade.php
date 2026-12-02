@props(['stats', 'recentCheckIns' => collect()])

<div id="scanner-root"
     data-validate-url="{{ route('checkin.validate') }}"
     data-checkin-url="{{ route('checkin.store') }}"
     data-stats-url="{{ route('checkin.stats') }}">
    <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
        <div class="card card-body">
            <p class="text-[11px] font-semibold uppercase tracking-[0.15em] text-muted">Total Tamu</p>
            <p class="mt-2 font-serif text-3xl font-semibold text-ink" data-stat="total_guests">{{ number_format($stats['total_guests'], 0, ',', '.') }}</p>
        </div>
        <div class="card card-body">
            <p class="text-[11px] font-semibold uppercase tracking-[0.15em] text-muted">Sudah Hadir</p>
            <p class="mt-2 font-serif text-3xl font-semibold text-success" data-stat="attended_guests">{{ number_format($stats['attended_guests'], 0, ',', '.') }}</p>
        </div>
        <div class="card card-body">
            <p class="text-[11px] font-semibold uppercase tracking-[0.15em] text-muted">Belum Hadir</p>
            <p class="mt-2 font-serif text-3xl font-semibold text-warning" data-stat="not_attended_guests">{{ number_format($stats['not_attended_guests'], 0, ',', '.') }}</p>
        </div>
        <div class="card card-body">
            <p class="text-[11px] font-semibold uppercase tracking-[0.15em] text-muted">Check-in Hari Ini</p>
            <p class="mt-2 font-serif text-3xl font-semibold text-info" data-stat="today_check_ins">{{ number_format($stats['today_check_ins'], 0, ',', '.') }}</p>
        </div>
    </section>

    <section class="mt-4 grid gap-4 lg:grid-cols-[1.15fr_0.85fr]">
        <div class="card card-body">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg font-semibold text-ink">Pemindai QR</h2>
                    <p class="mt-0.5 text-sm text-muted">Arahkan kamera ke QR undangan tamu atau masukkan token secara manual.</p>
                </div>
                <span id="scanner-status" class="badge-neutral">Kamera nonaktif</span>
            </div>

            <div class="mt-5 overflow-hidden rounded-2xl border border-line bg-ink/95">
                <div id="scanner-camera" class="mx-auto hidden w-full max-w-md [&_video]:w-full [&_video]:rounded-xl"></div>
                <div id="scanner-idle" class="flex aspect-[4/3] w-full flex-col items-center justify-center gap-3 px-6 text-center sm:aspect-[16/10]">
                    <span class="flex h-14 w-14 items-center justify-center rounded-full border border-ivory/20 bg-white/5 text-champagne">
                        <x-icon name="scan-line" class="h-7 w-7" />
                    </span>
                    <p class="font-serif text-lg text-ivory">Kamera belum aktif</p>
                    <p class="max-w-xs text-xs text-ivory/60">Tekan tombol mulai scan, lalu berikan izin akses kamera pada browser.</p>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap gap-2">
                <button type="button" id="scanner-start" class="btn-primary">
                    <x-icon name="camera" class="h-4 w-4" />
                    Mulai Scan
                </button>
                <button type="button" id="scanner-stop" class="btn-secondary hidden">
                    <x-icon name="square" class="h-4 w-4" />
                    Hentikan Kamera
                </button>
            </div>

            <form id="scanner-manual-form" class="mt-5 rounded-xl border border-line bg-ivory/60 p-4">
                <label class="label" for="scanner-manual-input">Input Token Manual</label>
                <div class="flex flex-col gap-2 sm:flex-row">
                    <input id="scanner-manual-input"
                           class="input font-mono text-xs"
                           type="text"
                           placeholder="Tempel token undangan atau URL undangan"
                           autocomplete="off"
                           spellcheck="false">
                    <button type="submit" class="btn-secondary shrink-0">
                        <x-icon name="search" class="h-4 w-4" />
                        Periksa
                    </button>
                </div>
                <p class="hint">Scanner menerima token 64 karakter maupun URL undangan lengkap.</p>
            </form>

            <div id="scanner-result" class="mt-4 hidden" aria-live="polite"></div>
        </div>

        <div class="table-wrap">
            <div class="flex items-center justify-between gap-3 border-b border-line/70 px-5 py-4">
                <h2 class="text-lg font-semibold text-ink">Check-in Terakhir</h2>
                <span class="badge-neutral">Real-time</span>
            </div>

            @if ($recentCheckIns->isEmpty())
                <x-empty-state icon="history" title="Belum ada check-in" description="Riwayat check-in terbaru akan tampil di sini." />
            @else
                <ul class="divide-y divide-line/70">
                    @foreach ($recentCheckIns as $checkIn)
                        <li class="flex items-center gap-3 px-5 py-3.5">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-success-soft text-success">
                                <x-icon name="check" class="h-4 w-4" />
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-ink">{{ $checkIn->guest?->name ?? 'Tamu dihapus' }}</p>
                                <p class="text-xs text-muted">
                                    {{ $checkIn->checked_in_at?->translatedFormat('d M, H:i') }} · {{ $checkIn->officer?->name ?? 'Petugas' }}
                                </p>
                            </div>
                            <span class="badge-success">{{ $checkIn->guest?->guest_count ?? 0 }} org</span>
                        </li>
                    @endforeach
                </ul>
            @endif

            <div class="border-t border-line/70 bg-cream/40 px-5 py-3">
                <p class="flex items-start gap-2 text-xs text-muted">
                    <x-icon name="info" class="mt-0.5 h-3.5 w-3.5 shrink-0" />
                    Setiap undangan hanya dapat digunakan satu kali. Sistem menolak check-in ganda secara otomatis.
                </p>
            </div>
        </div>
    </section>
</div>
