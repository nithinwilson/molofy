<?php

namespace App\Modules\Booking\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBoatBookingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'newsletter_consent' => $this->boolean('newsletter_consent'),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'departure_id' => ['required', 'integer', 'exists:departures,id'],
            'online_deposit' => ['required', 'numeric', 'min:0'],
            'passengers' => ['required', 'array', 'min:1'],
            'passengers.*.passenger_category_id' => ['required', 'integer', 'distinct', 'exists:passenger_categories,id'],
            'passengers.*.booked_count' => ['required', 'integer', 'min:0'],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'telephone' => ['required', 'string', 'max:50'],
            'referral_source' => ['nullable', 'string', 'max:255'],
            'street_house_number' => ['required', 'string', 'max:255'],
            'postal_code_city' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'special_requests' => ['nullable', 'string'],
            'newsletter_consent' => ['sometimes', 'boolean'],
        ];
    }
}
