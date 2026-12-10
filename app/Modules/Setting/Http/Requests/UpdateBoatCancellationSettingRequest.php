<?php

namespace App\Modules\Setting\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBoatCancellationSettingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool Always true; access is limited by route middleware.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules for the cancellation setting update.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'free_cancellation_hours' => ['required', 'integer', 'min:0', 'max:8760'],
        ];
    }
}
