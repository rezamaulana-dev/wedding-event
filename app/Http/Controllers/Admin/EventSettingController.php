<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EventRequest;
use App\Models\Event;
use App\Models\EventPhoto;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class EventSettingController extends Controller
{
    public function edit(): View
    {
        $event = $this->currentEvent()->load('photos');

        return view('admin.event.edit', compact('event'));
    }

    public function update(EventRequest $request, ActivityLogger $activityLogger): RedirectResponse
    {
        $event = $this->currentEvent();
        $validated = $request->validated();

        foreach (['groom_photo', 'bride_photo', 'main_photo'] as $column) {
            if ($request->hasFile($column)) {
                $validated[$column] = $this->replacePhoto($event, $request->file($column), $column);
            } else {
                unset($validated[$column]);
            }
        }

        $event->update($validated);

        $activityLogger->log('event_updated', 'Informasi pernikahan diperbarui.', $event);

        return redirect()->route('admin.event.edit')->with('success', 'Informasi pernikahan berhasil diperbarui.');
    }

    public function storePhoto(Request $request, ActivityLogger $activityLogger): JsonResponse|RedirectResponse
    {
        $request->validate([
            'photos' => ['required', 'array', 'min:1', 'max:8'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'photos.required' => 'Pilih minimal satu foto galeri.',
        ]);

        $event = $this->currentEvent();
        $sortOrder = (int) $event->photos()->max('sort_order');
        $uploaded = 0;

        foreach ($request->file('photos') as $file) {
            $path = $file->store('event', 'public');

            EventPhoto::create([
                'event_id' => $event->id,
                'path' => $path,
                'caption' => null,
                'sort_order' => ++$sortOrder,
            ]);

            $uploaded++;
        }

        $activityLogger->log('event_updated', $uploaded.' foto galeri ditambahkan.', $event);

        if ($request->expectsJson()) {
            return response()->json(['message' => $uploaded.' foto berhasil diunggah.']);
        }

        return back()->with('success', $uploaded.' foto berhasil diunggah.');
    }

    public function destroyPhoto(Request $request, EventPhoto $photo, ActivityLogger $activityLogger): JsonResponse|RedirectResponse
    {
        if ($photo->path && Storage::disk('public')->exists($photo->path)) {
            Storage::disk('public')->delete($photo->path);
        }

        $photo->delete();

        $activityLogger->log('event_updated', 'Satu foto galeri dihapus.', $photo->event);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Foto berhasil dihapus.']);
        }

        return back()->with('success', 'Foto berhasil dihapus.');
    }

    private function currentEvent(): Event
    {
        return Event::query()->oldest('id')->first() ?? Event::create([
            'groom_name' => 'Nama Mempelai Pria',
            'bride_name' => 'Nama Mempelai Wanita',
            'event_date' => now()->addMonths(3)->toDateString(),
        ]);
    }

    private function replacePhoto(Event $event, UploadedFile $file, string $column): string
    {
        $oldPath = $event->{$column};

        $path = $file->store('event', 'public');

        if ($oldPath && Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }

        return $path;
    }
}
