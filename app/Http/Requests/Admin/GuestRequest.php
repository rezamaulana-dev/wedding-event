<?php

namespace App\Http\Requests\Admin;

use App\Enums\RsvpStatus;
use App\Models\Guest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GuestRequest extends FormRequest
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
        /** @var Guest|null $guest */
        $guest = $this->route('guest');

        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:190', Rule::unique('guests', 'email')->ignore($guest?->id)],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s().]+$/'],
            'address' => ['nullable', 'string', 'max:500'],
            'guest_count' => ['required', 'integer', 'min:1', 'max:20'],
            'rsvp_status' => ['nullable', Rule::enum(RsvpStatus::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'phone.regex' => 'Nomor telepon hanya boleh berisi angka, spasi, dan simbol + - ( ).',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name')),
            'email' => filled($this->input('email')) ? strtolower(trim((string) $this->input('email'))) : null,
            'phone' => filled($this->input('phone')) ? trim((string) $this->input('phone')) : null,
            'address' => filled($this->input('address')) ? trim((string) $this->input('address')) : null,
            'guest_count' => (int) $this->input('guest_count', 1),
            'rsvp_status' => $this->input('rsvp_status') ?: RsvpStatus::Pending->value,
        ]);
    }
}
