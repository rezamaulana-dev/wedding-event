<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\OfficerRequest;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OfficerController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:active,inactive'],
        ]);

        $officers = User::query()
            ->where('role', UserRole::Officer)
            ->withCount([
                'checkIns',
                'checkIns as today_check_ins_count' => fn (Builder $query) => $query->whereDate('checked_in_at', today()),
            ])
            ->when($filters['q'] ?? null, function (Builder $query, string $term): void {
                $query->where(function (Builder $query) use ($term): void {
                    $query->where('name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%");
                });
            })
            ->when(($filters['status'] ?? null) === 'active', fn (Builder $query) => $query->where('is_active', true))
            ->when(($filters['status'] ?? null) === 'inactive', fn (Builder $query) => $query->where('is_active', false))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => User::query()->where('role', UserRole::Officer)->count(),
            'active' => User::query()->where('role', UserRole::Officer)->where('is_active', true)->count(),
            'inactive' => User::query()->where('role', UserRole::Officer)->where('is_active', false)->count(),
        ];

        return view('admin.officers.index', compact('officers', 'filters', 'stats'));
    }

    public function store(OfficerRequest $request, ActivityLogger $activityLogger): JsonResponse|RedirectResponse
    {
        $user = User::create([
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'password' => $request->validated('password'),
            'role' => UserRole::Officer,
            'is_active' => $request->boolean('is_active'),
        ]);

        $activityLogger->log('officer_created', 'Akun petugas '.$user->name.' dibuat.', $user);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Akun petugas berhasil dibuat.'], 201);
        }

        return back()->with('success', 'Akun petugas berhasil dibuat.');
    }

    public function update(OfficerRequest $request, User $user, ActivityLogger $activityLogger): JsonResponse|RedirectResponse
    {
        abort_unless($user->isOfficer(), 404);

        if ($user->is($request->user()) && ! $request->boolean('is_active')) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Anda tidak dapat menonaktifkan akun sendiri.'], 422)
                : back()->with('error', 'Anda tidak dapat menonaktifkan akun sendiri.');
        }

        $data = [
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'is_active' => $request->boolean('is_active'),
        ];

        if (filled($request->validated('password'))) {
            $data['password'] = $request->validated('password');
        }

        $user->update($data);

        $activityLogger->log('officer_updated', 'Akun petugas '.$user->name.' diperbarui.', $user);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Data petugas berhasil diperbarui.']);
        }

        return back()->with('success', 'Data petugas berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user, ActivityLogger $activityLogger): JsonResponse|RedirectResponse
    {
        abort_unless($user->isOfficer(), 404);

        if ($user->is($request->user())) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Anda tidak dapat menghapus akun sendiri.'], 422)
                : back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $name = $user->name;
        $user->delete();

        $activityLogger->log('officer_deleted', 'Akun petugas '.$name.' dihapus.');

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Akun petugas '.$name.' berhasil dihapus.']);
        }

        return back()->with('success', 'Akun petugas berhasil dihapus.');
    }

    public function toggle(Request $request, User $user, ActivityLogger $activityLogger): JsonResponse|RedirectResponse
    {
        abort_unless($user->isOfficer(), 404);

        if ($user->is($request->user())) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Anda tidak dapat menonaktifkan akun sendiri.'], 422)
                : back()->with('error', 'Anda tidak dapat menonaktifkan akun sendiri.');
        }

        $user->update(['is_active' => ! $user->is_active]);

        $activityLogger->log(
            'officer_updated',
            'Akun petugas '.$user->name.' '.($user->is_active ? 'diaktifkan' : 'dinonaktifkan').'.',
            $user,
        );

        $message = 'Akun petugas '.$user->name.' '.($user->is_active ? 'diaktifkan' : 'dinonaktifkan').'.';

        return $request->expectsJson()
            ? response()->json(['message' => $message, 'is_active' => $user->is_active])
            : back()->with('success', $message);
    }
}
