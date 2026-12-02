@extends('layouts.admin')

@section('title', 'Pengaturan Event')

@section('content')
    @php
        $akadValue = $event->akad_time ? \Illuminate\Support\Carbon::parse($event->akad_time)->format('H:i') : '';
        $receptionValue = $event->reception_time ? \Illuminate\Support\Carbon::parse($event->reception_time)->format('H:i') : '';
        $storage = \Illuminate\Support\Facades\Storage::disk('public');
    @endphp

    <div id="event-page" data-photo-delete-url="{{ route('admin.event.photos.destroy', ['photo' => '__ID__']) }}">
        <x-page-header
            eyebrow="Identitas Acara"
            title="Pengaturan Event"
            subtitle="Semua perubahan di halaman ini langsung memengaruhi tampilan undangan publik."
        >
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn-secondary btn-sm">
                <x-icon name="external-link" class="h-4 w-4" />
                Lihat Undangan
            </a>
        </x-page-header>

        <form method="POST" action="{{ route('admin.event.update') }}" enctype="multipart/form-data" class="grid gap-4 lg:grid-cols-[1.4fr_0.6fr]" data-validate>
            @csrf
            @method('PUT')

            <div class="space-y-4">
                <div class="card card-body">
                    <h2 class="flex items-center gap-2 text-lg font-semibold text-ink">
                        <x-icon name="heart" class="h-4 w-4 text-champagne" />
                        Data Mempelai
                    </h2>

                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div data-field>
                            <label class="label" for="groom_name">Nama Lengkap Mempelai Pria <span class="text-danger">*</span></label>
                            <input class="input" type="text" id="groom_name" name="groom_name" value="{{ old('groom_name', $event->groom_name) }}" required maxlength="120">
                            @error('groom_name') <p class="error-text">{{ $message }}</p> @enderror
                        </div>
                        <div data-field>
                            <label class="label" for="groom_nickname">Nama Panggilan Pria</label>
                            <input class="input" type="text" id="groom_nickname" name="groom_nickname" value="{{ old('groom_nickname', $event->groom_nickname) }}" maxlength="50">
                            @error('groom_nickname') <p class="error-text">{{ $message }}</p> @enderror
                        </div>
                        <div class="sm:col-span-2" data-field>
                            <label class="label" for="groom_parents">Orang Tua Mempelai Pria</label>
                            <input class="input" type="text" id="groom_parents" name="groom_parents" value="{{ old('groom_parents', $event->groom_parents) }}" maxlength="500" placeholder="Contoh: Bapak H. Aditya & Ibu Hj. Siti">
                            @error('groom_parents') <p class="error-text">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-2 border-t border-line/70 pt-4" data-field>
                            <label class="label" for="bride_name">Nama Lengkap Mempelai Wanita <span class="text-danger">*</span></label>
                            <input class="input" type="text" id="bride_name" name="bride_name" value="{{ old('bride_name', $event->bride_name) }}" required maxlength="120">
                            @error('bride_name') <p class="error-text">{{ $message }}</p> @enderror
                        </div>
                        <div data-field>
                            <label class="label" for="bride_nickname">Nama Panggilan Wanita</label>
                            <input class="input" type="text" id="bride_nickname" name="bride_nickname" value="{{ old('bride_nickname', $event->bride_nickname) }}" maxlength="50">
                            @error('bride_nickname') <p class="error-text">{{ $message }}</p> @enderror
                        </div>
                        <div class="sm:col-span-2" data-field>
                            <label class="label" for="bride_parents">Orang Tua Mempelai Wanita</label>
                            <input class="input" type="text" id="bride_parents" name="bride_parents" value="{{ old('bride_parents', $event->bride_parents) }}" maxlength="500" placeholder="Contoh: Bapak H. Mahardika & Ibu Hj. Ratna">
                            @error('bride_parents') <p class="error-text">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="card card-body">
                    <h2 class="flex items-center gap-2 text-lg font-semibold text-ink">
                        <x-icon name="calendar-days" class="h-4 w-4 text-champagne" />
                        Waktu &amp; Lokasi
                    </h2>

                    <div class="mt-4 grid gap-4 sm:grid-cols-3">
                        <div data-field>
                            <label class="label" for="event_date">Tanggal Acara <span class="text-danger">*</span></label>
                            <input class="input" type="date" id="event_date" name="event_date" value="{{ old('event_date', $event->event_date?->format('Y-m-d')) }}" required>
                            @error('event_date') <p class="error-text">{{ $message }}</p> @enderror
                        </div>
                        <div data-field>
                            <label class="label" for="akad_time">Jam Akad</label>
                            <input class="input" type="time" id="akad_time" name="akad_time" value="{{ old('akad_time', $akadValue) }}">
                            @error('akad_time') <p class="error-text">{{ $message }}</p> @enderror
                        </div>
                        <div data-field>
                            <label class="label" for="reception_time">Jam Resepsi</label>
                            <input class="input" type="time" id="reception_time" name="reception_time" value="{{ old('reception_time', $receptionValue) }}">
                            @error('reception_time') <p class="error-text">{{ $message }}</p> @enderror
                        </div>
                        <div class="sm:col-span-3" data-field>
                            <label class="label" for="venue">Nama Gedung / Venue</label>
                            <input class="input" type="text" id="venue" name="venue" value="{{ old('venue', $event->venue) }}" maxlength="190">
                            @error('venue') <p class="error-text">{{ $message }}</p> @enderror
                        </div>
                        <div class="sm:col-span-3" data-field>
                            <label class="label" for="address">Alamat Lengkap</label>
                            <textarea class="textarea" id="address" name="address" maxlength="500">{{ old('address', $event->address) }}</textarea>
                            @error('address') <p class="error-text">{{ $message }}</p> @enderror
                        </div>
                        <div class="sm:col-span-3" data-field>
                            <label class="label" for="maps_url">Tautan Google Maps</label>
                            <input class="input" type="url" id="maps_url" name="maps_url" value="{{ old('maps_url', $event->maps_url) }}" maxlength="2000" placeholder="https://maps.google.com/...">
                            <p class="hint">Kosongkan untuk membuat tautan otomatis dari nama venue dan alamat.</p>
                            @error('maps_url') <p class="error-text">{{ $message }}</p> @enderror
                        </div>
                        <div class="sm:col-span-3" data-field>
                            <label class="label" for="description">Deskripsi / Kata Pengantar</label>
                            <textarea class="textarea" id="description" name="description" maxlength="2000">{{ old('description', $event->description) }}</textarea>
                            @error('description') <p class="error-text">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="card card-body">
                    <h2 class="flex items-center gap-2 text-lg font-semibold text-ink">
                        <x-icon name="gift" class="h-4 w-4 text-champagne" />
                        Informasi Hadiah
                    </h2>

                    <div class="mt-4 grid gap-4 sm:grid-cols-3">
                        <div data-field>
                            <label class="label" for="bank_name">Nama Bank</label>
                            <input class="input" type="text" id="bank_name" name="bank_name" value="{{ old('bank_name', $event->bank_name) }}" maxlength="100">
                            @error('bank_name') <p class="error-text">{{ $message }}</p> @enderror
                        </div>
                        <div data-field>
                            <label class="label" for="bank_account_number">Nomor Rekening</label>
                            <input class="input" type="text" id="bank_account_number" name="bank_account_number" value="{{ old('bank_account_number', $event->bank_account_number) }}" maxlength="50">
                            @error('bank_account_number') <p class="error-text">{{ $message }}</p> @enderror
                        </div>
                        <div data-field>
                            <label class="label" for="bank_account_name">Atas Nama</label>
                            <input class="input" type="text" id="bank_account_name" name="bank_account_name" value="{{ old('bank_account_name', $event->bank_account_name) }}" maxlength="120">
                            @error('bank_account_name') <p class="error-text">{{ $message }}</p> @enderror
                        </div>
                        <div class="sm:col-span-3" data-field>
                            <label class="label" for="gift_note">Catatan Hadiah</label>
                            <textarea class="textarea" id="gift_note" name="gift_note" maxlength="1000">{{ old('gift_note', $event->gift_note) }}</textarea>
                            @error('gift_note') <p class="error-text">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <a href="{{ route('admin.event.edit') }}" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-primary">
                        <x-icon name="save" class="h-4 w-4" />
                        Simpan Perubahan
                    </button>
                </div>
            </div>

            <aside class="space-y-4">
                <div class="card card-body">
                    <h2 class="text-lg font-semibold text-ink">Foto Utama &amp; Mempelai</h2>
                    <p class="mt-0.5 text-sm text-muted">Format JPG, PNG, atau WebP. Maksimal 5 MB per foto.</p>

                    <div class="mt-4 space-y-4">
                        @foreach ([
                            ['field' => 'main_photo', 'label' => 'Foto Sampul Undangan', 'value' => $event->main_photo],
                            ['field' => 'groom_photo', 'label' => 'Foto Mempelai Pria', 'value' => $event->groom_photo],
                            ['field' => 'bride_photo', 'label' => 'Foto Mempelai Wanita', 'value' => $event->bride_photo],
                        ] as $photoField)
                            <div>
                                <label class="label" for="{{ $photoField['field'] }}">{{ $photoField['label'] }}</label>
                                <div class="overflow-hidden rounded-xl border border-line bg-cream/50">
                                    <img id="preview-{{ $photoField['field'] }}"
                                         src="{{ $photoField['value'] ? $storage->url($photoField['value']) : '' }}"
                                         alt="{{ $photoField['label'] }}"
                                         class="aspect-[4/3] w-full object-cover {{ $photoField['value'] ? '' : 'hidden' }}">
                                    <div id="placeholder-{{ $photoField['field'] }}" class="flex aspect-[4/3] flex-col items-center justify-center gap-2 text-muted {{ $photoField['value'] ? 'hidden' : '' }}">
                                        <x-icon name="image" class="h-7 w-7" />
                                        <span class="text-xs">Belum ada foto</span>
                                    </div>
                                </div>
                                <input class="input mt-2 text-xs" type="file" id="{{ $photoField['field'] }}" name="{{ $photoField['field'] }}" accept="image/jpeg,image/png,image/webp" data-preview-target="#preview-{{ $photoField['field'] }}">
                                @error($photoField['field']) <p class="error-text">{{ $message }}</p> @enderror
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="card card-body">
                    <h2 class="text-lg font-semibold text-ink">Ringkasan</h2>
                    <dl class="mt-3 space-y-3 text-sm">
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-muted">Nama pasangan</dt>
                            <dd class="max-w-[160px] truncate text-right font-medium text-ink">{{ $event->groomDisplayName() }} &amp; {{ $event->brideDisplayName() }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-muted">Tanggal</dt>
                            <dd class="text-right font-medium text-ink">{{ $event->event_date?->translatedFormat('d M Y') }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-muted">Foto galeri</dt>
                            <dd class="font-medium text-ink">{{ $event->photos->count() }} foto</dd>
                        </div>
                    </dl>
                </div>
            </aside>
        </form>

        <section class="mt-4 grid gap-4 lg:grid-cols-[0.6fr_1.4fr]">
            <form method="POST" action="{{ route('admin.event.photos.store') }}" enctype="multipart/form-data" class="card card-body" data-validate>
                @csrf
                <h2 class="text-lg font-semibold text-ink">Tambah Foto Galeri</h2>
                <p class="mt-0.5 text-sm text-muted">Pilih hingga 8 foto sekaligus. Urutan mengikuti urutan unggahan.</p>

                <div class="mt-4 rounded-xl border-2 border-dashed border-line bg-ivory/60 px-4 py-10 text-center">
                    <x-icon name="upload" class="mx-auto h-7 w-7 text-champagne" />
                    <p class="mt-2 text-sm font-medium text-cocoa">Pilih foto dari perangkat</p>
                    <p class="mt-1 text-xs text-muted">JPG, PNG, WebP · maks. 5 MB per foto</p>
                    <input class="mt-3 w-full text-xs" type="file" id="gallery-photos" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple required>
                    @error('photos') <p class="error-text">{{ $message }}</p> @enderror
                    @error('photos.*') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div id="gallery-preview" class="mt-3 hidden grid grid-cols-3 gap-2"></div>

                <button type="submit" class="btn-primary mt-4 w-full">
                    <x-icon name="upload" class="h-4 w-4" />
                    Unggah Foto
                </button>
            </form>

            <div class="card card-body">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-lg font-semibold text-ink">Galeri Saat Ini</h2>
                    <span class="badge-neutral">{{ $event->photos->count() }} foto</span>
                </div>

                @if ($event->photos->isEmpty())
                    <x-empty-state icon="image" title="Galeri masih kosong" description="Unggah foto untuk ditampilkan pada bagian galeri undangan." />
                @else
                    <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-4">
                        @foreach ($event->photos as $photo)
                            <figure class="group relative overflow-hidden rounded-xl border border-line">
                                <img src="{{ $storage->url($photo->path) }}" alt="{{ $photo->caption ?: 'Foto galeri '.$loop->iteration }}" class="aspect-square w-full object-cover" loading="lazy">
                                <div class="absolute inset-0 flex items-end justify-end bg-gradient-to-t from-ink/60 via-transparent to-transparent p-2 opacity-0 transition group-hover:opacity-100">
                                    <button type="button"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-white/90 text-danger transition hover:bg-white"
                                            data-photo-delete="{{ $photo->id }}"
                                            data-photo-caption="{{ $photo->caption ?: 'Foto '.$loop->iteration }}"
                                            aria-label="Hapus foto">
                                        <x-icon name="trash-2" class="h-4 w-4" />
                                    </button>
                                </div>
                            </figure>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    </div>

    @push('scripts')
        @vite('resources/js/event.js')
    @endpush
@endsection
