<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AttendanceStatus;
use App\Enums\RsvpStatus;
use App\Http\Controllers\Controller;
use App\Models\CheckIn;
use App\Models\Guest;
use App\Models\Rsvp;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->validatedFilters($request);

        $summary = [
            'total_guests' => Guest::query()->count(),
            'attended' => Guest::query()->where('attendance_status', AttendanceStatus::Attended)->count(),
            'not_attended' => Guest::query()->where('attendance_status', AttendanceStatus::NotAttended)->count(),
            'rsvp_total' => Rsvp::query()->count(),
            'rsvp_attending' => Rsvp::query()->where('status', RsvpStatus::Attending)->count(),
            'invited_persons' => (int) Guest::query()->sum('guest_count'),
            'attended_persons' => (int) Guest::query()->where('attendance_status', AttendanceStatus::Attended)->sum('guest_count'),
        ];

        $summary['attendance_percentage'] = $summary['total_guests'] > 0
            ? round(($summary['attended'] / $summary['total_guests']) * 100, 1)
            : 0;

        $checkIns = $this->filteredCheckIns($filters)
            ->paginate(15)
            ->withQueryString();

        $officers = User::query()
            ->whereHas('checkIns')
            ->withCount('checkIns')
            ->orderByDesc('check_ins_count')
            ->get();

        $officerOptions = User::query()
            ->whereIn('id', CheckIn::query()->whereNotNull('officer_id')->select('officer_id'))
            ->orderBy('name')
            ->get();

        return view('admin.reports.index', compact('filters', 'summary', 'checkIns', 'officers', 'officerOptions'));
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $this->validatedFilters($request);

        $guests = Guest::query()
            ->with(['invitation', 'checkIn.officer'])
            ->search($filters['q'] ?? null)
            ->when($filters['attendance'] ?? null, fn (Builder $query, string $attendance) => $query->where('attendance_status', $attendance))
            ->when($filters['date_from'] ?? null, function (Builder $query, string $date): void {
                $query->whereHas('checkIn', fn (Builder $checkIn) => $checkIn->whereDate('checked_in_at', '>=', $date));
            })
            ->when($filters['date_to'] ?? null, function (Builder $query, string $date): void {
                $query->whereHas('checkIn', fn (Builder $checkIn) => $checkIn->whereDate('checked_in_at', '<=', $date));
            })
            ->when($filters['officer_id'] ?? null, function (Builder $query, int $officerId): void {
                $query->whereHas('checkIn', fn (Builder $checkIn) => $checkIn->where('officer_id', $officerId));
            })
            ->orderBy('name')
            ->get();

        $filename = 'laporan-kehadiran-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($guests): void {
            $output = fopen('php://output', 'w');

            fwrite($output, "\xEF\xBB\xBF");

            fputcsv($output, [
                'No', 'Nama Tamu', 'Email', 'Telepon', 'Jumlah Diundang',
                'Jumlah Hadir', 'Status Undangan', 'Status RSVP', 'Status Kehadiran',
                'Waktu Check-in', 'Petugas Check-in',
            ]);

            foreach ($guests as $index => $guest) {
                fputcsv($output, [
                    $index + 1,
                    $guest->name,
                    $guest->email ?? '-',
                    $guest->phone ?? '-',
                    $guest->guest_count,
                    $guest->checkIn ? $guest->guest_count : 0,
                    $guest->invitation?->status?->label() ?? '-',
                    $guest->rsvp_status?->label() ?? '-',
                    $guest->attendance_status?->label() ?? '-',
                    $guest->checked_in_at?->translatedFormat('d/m/Y H:i:s') ?? '-',
                    $guest->checkIn?->officer?->name ?? '-',
                ]);
            }

            fclose($output);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedFilters(Request $request): array
    {
        return $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'attendance' => ['nullable', Rule::in(['attended', 'not_attended'])],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'officer_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return Builder<CheckIn>
     */
    private function filteredCheckIns(array $filters): Builder
    {
        return CheckIn::query()
            ->with(['guest', 'officer'])
            ->when($filters['q'] ?? null, function (Builder $query, string $term): void {
                $query->whereHas('guest', fn (Builder $guest) => $guest->search($term));
            })
            ->when($filters['date_from'] ?? null, fn (Builder $query, string $date) => $query->whereDate('checked_in_at', '>=', $date))
            ->when($filters['date_to'] ?? null, fn (Builder $query, string $date) => $query->whereDate('checked_in_at', '<=', $date))
            ->when($filters['officer_id'] ?? null, fn (Builder $query, int $officerId) => $query->where('officer_id', $officerId))
            ->latest('checked_in_at');
    }
}
