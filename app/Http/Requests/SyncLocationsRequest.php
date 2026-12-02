<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SyncLocationsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'locations' => [
                'required',
                'array',
                'min:1',
                'max:100',
            ],

            'locations.*.client_uuid' => [
                'required',
                'uuid',
            ],

            'locations.*.latitude' => [
                'required',
                'numeric',
                'between:-90,90',
            ],

            'locations.*.longitude' => [
                'required',
                'numeric',
                'between:-180,180',
            ],

            'locations.*.recorded_at' => [
                'required',
                'date',
            ],

            'locations.*.speed' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'locations.*.accuracy' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'locations.*.heading' => [
                'nullable',
                'numeric',
                'between:0,360',
            ],
        ];
    }
}