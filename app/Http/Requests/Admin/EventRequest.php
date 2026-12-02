<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class EventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'groom_name' => ['required', 'string', 'max:120'],
            'groom_nickname' => ['nullable', 'string', 'max:50'],
            'bride_name' => ['required', 'string', 'max:120'],
            'bride_nickname' => ['nullable', 'string', 'max:50'],
            'groom_parents' => ['nullable', 'string', 'max:500'],
            'bride_parents' => ['nullable', 'string', 'max:500'],
            'event_date' => ['required', 'date'],
            'akad_time' => ['nullable', 'date_format:H:i'],
            'reception_time' => ['nullable', 'date_format:H:i'],
            'venue' => ['nullable', 'string', 'max:190'],
            'address' => ['nullable', 'string', 'max:500'],
            'maps_url' => ['nullable', 'url', 'max:2000'],
            'description' => ['nullable', 'string', 'max:2000'],
            'bank_name' => ['nullable', 'string', 'max:100'],
            'bank_account_number' => ['nullable', 'string', 'max:50'],
            'bank_account_name' => ['nullable', 'string', 'max:120'],
            'gift_note' => ['nullable', 'string', 'max:1000'],
            'groom_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'bride_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'main_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'groom_name' => trim((string) $this->input('groom_name')),
            'bride_name' => trim((string) $this->input('bride_name')),
            'akad_time' => $this->filled('akad_time') ? $this->input('akad_time') : null,
            'reception_time' => $this->filled('reception_time') ? $this->input('reception_time') : null,
        ]);
    }
}
