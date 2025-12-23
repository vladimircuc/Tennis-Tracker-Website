<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePracticeSessionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'date'         => ['required', 'date'],
            'duration_min' => ['required', 'integer', 'min:1', 'max:600'],
            'focus'        => ['required', 'string', 'max:120'],
            'intensity'    => ['nullable', 'string', 'max:50'],
            'notes'        => ['nullable', 'string', 'max:2000'],
        ];
    }
}
