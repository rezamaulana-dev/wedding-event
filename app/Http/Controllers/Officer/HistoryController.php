<?php

namespace App\Http\Controllers\Officer;

use App\Http\Controllers\Controller;
use App\Models\CheckIn;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HistoryController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'scope' => ['nullable', Rule::in(['all', 'mine'])],
            'date' => ['nullable', 'date'],
        ]);

        $checkIns = CheckIn::query()
            ->with(['guest', 'officer'])
            ->when(($filters['scope'] ?? 'mine') === 'mine', fn ($query) => $query->where('officer_id', $request->user()->id))
            ->when($filters['q'] ?? null, function ($query, string $term): void {
                $query->whereHas('guest', fn ($guest) => $guest->search($term));
            })
            ->when($filters['date'] ?? null, fn ($query, string $date) => $query->whereDate('checked_in_at', $date))
            ->latest('checked_in_at')
            ->paginate(15)
            ->withQueryString();

        $summary = [
            'my_total' => CheckIn::query()->where('officer_id', $request->user()->id)->count(),
            'my_today' => CheckIn::query()->where('officer_id', $request->user()->id)->whereDate('checked_in_at', today())->count(),
            'all_total' => CheckIn::query()->count(),
        ];

        return view('officer.history', compact('checkIns', 'filters', 'summary'));
    }
}
