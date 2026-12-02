<?php

namespace App\Http\Requests\Public;

use App\Models\Invitation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class RsvpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', 'in:attending,not_attending'],
            'attendee_count' => ['required', 'integer', 'min:0', 'max:20'],
            'message' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $invitation = Invitation::query()
                    ->with('guest')
                    ->where('token', $this->route('token'))
                    ->first();

                if (! $invitation) {
                    return;
                }

                $guest = $invitation->guest;

                if ($this->input('status') === 'attending') {
                    $count = (int) $this->input('attendee_count');

                    if ($count < 1) {
                        $validator->errors()->add('attendee_count', 'Jumlah tamu yang hadir minimal 1 orang.');
                    } elseif ($count > $guest->guest_count) {
                        $validator->errors()->add(
                            'attendee_count',
                            'Jumlah tamu yang hadir tidak boleh melebihi jumlah yang diundang ('.$guest->guest_count.' orang).',
                        );
                    }
                }
            },
        ];
    }

    protected function prepareForValidation(): void
    {
        $count = $this->input('status') === 'not_attending' ? 0 : (int) $this->input('attendee_count', 1);

        $this->merge([
            'attendee_count' => $count,
            'message' => filled($this->input('message')) ? trim((string) $this->input('message')) : null,
        ]);
    }
}
