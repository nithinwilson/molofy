<?php

namespace App\Modules\Booking\Http\Requests;

use App\Modules\Booking\Models\BoatBooking;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBoatBookingStatusRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(BoatBooking::STATUSES)],
            'notes' => ['nullable', 'string'],
        ];
    }
}
