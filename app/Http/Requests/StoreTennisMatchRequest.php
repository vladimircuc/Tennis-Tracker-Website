<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTennisMatchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'played_on'   => ['required', 'date'],
            'opponent'    => ['required', 'string', 'max:120'],
            'scoreline'   => ['required', 'string', 'max:60'],
            'result'      => ['required', 'in:Win,Loss'],
            'surface'     => ['nullable', 'string', 'max:60'],
            'location'    => ['nullable', 'string', 'max:120'],
            'duration_min'=> ['nullable', 'integer', 'min:1', 'max:600'],
            'notes'       => ['nullable', 'string', 'max:2000'],
        ];
    }
}
