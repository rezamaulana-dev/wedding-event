@extends('layouts.admin')

@section('title', 'Scan QR')

@section('content')
    <x-page-header
        eyebrow="Validasi Kehadiran"
        title="Scan QR Undangan"
        subtitle="Pindai QR code undangan untuk memvalidasi dan mencatat kehadiran tamu."
    >
        <a href="{{ route('admin.reports.index') }}" class="btn-secondary btn-sm">
            <x-icon name="file-bar-chart" class="h-4 w-4" />
            Laporan Kehadiran
        </a>
    </x-page-header>

    <x-scan-panel :stats="$stats" :recent-check-ins="$recentCheckIns" />

    @push('scripts')
        @vite('resources/js/scanner.js')
    @endpush
@endsection
