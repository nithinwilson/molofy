<?php

namespace App\Modules\Booking\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBookingRequest extends FormRequest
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
            'boat_id' => ['required', 'integer', 'exists:boats,id'],
            'trip_id' => [
                'required',
                'integer',
                Rule::exists('trips', 'id')->where(fn ($query) => $query->where('boat_id', $this->integer('boat_id'))),
            ],
            'total_amount' => ['required', 'numeric', 'min:0'],
            'online_deposit' => ['required', 'numeric', 'min:0', 'lte:total_amount'],
            'passenger_category_id' => ['required', 'integer', 'exists:passenger_categories,id'],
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
