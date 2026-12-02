@if ($guests->isEmpty())
    <x-empty-state icon="users" title="Tamu tidak ditemukan" description="Belum ada data tamu yang sesuai dengan pencarian atau filter Anda.">
        <button type="button" class="btn-primary btn-sm" data-guest-create>
            <x-icon name="plus" class="h-4 w-4" />
            Tambah Tamu
        </button>
    </x-empty-state>
@else
    <div class="overflow-x-auto">
        <table class="table-base">
            <thead>
                <tr>
                    <th class="w-10">
                        <input type="checkbox" class="h-4 w-4 rounded border-line text-champagne focus:ring-champagne" data-select-all aria-label="Pilih semua tamu">
                    </th>
                    <th>Nama Tamu</th>
                    <th>Kontak</th>
                    <th>Jumlah</th>
                    <th>RSVP</th>
                    <th>Undangan</th>
                    <th>Kehadiran</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($guests as $guest)
                    @php
                        $invitation = $guest->invitation;
                        $payload = [
                            'id' => $guest->id,
                            'name' => $guest->name,
                            'email' => $guest->email,
                            'phone' => $guest->phone,
                            'address' => $guest->address,
                            'guest_count' => $guest->guest_count,
                            'rsvp_status' => $guest->rsvp_status?->value,
                        ];
                    @endphp
                    <tr data-guest-row="{{ $guest->id }}">
                        <td>
                            <input type="checkbox" class="h-4 w-4 rounded border-line text-champagne focus:ring-champagne" value="{{ $guest->id }}" data-select-item aria-label="Pilih {{ $guest->name }}">
                        </td>
                        <td>
                            <p class="font-medium text-ink">{{ $guest->name }}</p>
                            <p class="max-w-[220px] truncate text-xs text-muted">{{ $guest->address ?: 'Alamat belum diisi' }}</p>
                        </td>
                        <td>
                            <p class="text-sm text-cocoa">{{ $guest->email ?: '-' }}</p>
                            <p class="text-xs text-muted">{{ $guest->phone ?: 'Tanpa telepon' }}</p>
                        </td>
                        <td class="whitespace-nowrap">{{ $guest->guest_count }} orang</td>
                        <td>
                            @if ($guest->rsvp_status)
                                <x-badge :tone="$guest->rsvp_status->tone()">{{ $guest->rsvp_status->label() }}</x-badge>
                            @else
                                <span class="text-xs text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if ($invitation)
                                <x-badge :tone="$invitation->status->tone()">{{ $invitation->status->label() }}</x-badge>
                                @if ($invitation->sent_at)
                                    <p class="mt-1 text-[11px] text-muted">{{ $invitation->sent_at->translatedFormat('d M Y') }}</p>
                                @endif
                            @else
                                <x-badge tone="neutral">Belum ada</x-badge>
                            @endif
                        </td>
                        <td>
                            <x-badge :tone="$guest->attendance_status->tone()">{{ $guest->attendance_status->label() }}</x-badge>
                        </td>
                        <td>
                            <div class="flex items-center justify-end gap-1">
                                <button type="button" class="btn-icon" title="Lihat detail" data-guest-detail="{{ $guest->id }}">
                                    <x-icon name="eye" class="h-4 w-4" />
                                </button>
                                <button type="button" class="btn-icon" title="QR Code" data-guest-qr="{{ $guest->id }}" data-guest-name="{{ $guest->name }}">
                                    <x-icon name="qr-code" class="h-4 w-4" />
                                </button>
                                <button type="button" class="btn-icon" title="Kirim undangan" data-guest-send="{{ $guest->id }}" data-guest-name="{{ $guest->name }}">
                                    <x-icon name="send" class="h-4 w-4" />
                                </button>
                                <button type="button" class="btn-icon" title="Edit tamu" data-guest-edit='@json($payload)'>
                                    <x-icon name="pencil" class="h-4 w-4" />
                                </button>
                                <button type="button" class="btn-icon text-danger hover:border-danger/40 hover:bg-danger-soft" title="Hapus tamu" data-guest-delete="{{ $guest->id }}" data-guest-name="{{ $guest->name }}">
                                    <x-icon name="trash-2" class="h-4 w-4" />
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="border-t border-line/70 px-4 py-3">
        {{ $guests->links() }}
    </div>
@endif
