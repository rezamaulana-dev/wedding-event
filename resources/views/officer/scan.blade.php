@extends('layouts.officer')

@section('title', 'Scan QR')

@section('content')
    <x-page-header
        eyebrow="Penerimaan Tamu"
        title="Scan QR Undangan"
        subtitle="Pindai QR code atau masukkan token undangan untuk mencatat kehadiran tamu."
    />

    <x-scan-panel :stats="$stats" :recent-check-ins="$recentCheckIns" />

    @push('scripts')
        @vite('resources/js/scanner.js')
    @endpush
@endsection
