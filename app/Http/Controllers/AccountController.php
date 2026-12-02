<?php

namespace App\Http\Controllers;

use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class AccountController extends Controller
{
    public function updatePassword(Request $request, ActivityLogger $activityLogger): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
        ]);

        $user = $request->user();
        $user->update(['password' => $validated['password']]);

        $activityLogger->log('password_changed', $user->name.' memperbarui password akun.', $user);

        return back()->with('success', 'Password berhasil diperbarui.');
    }
}
