<?php

namespace App\Modules\Booking\Http\Requests;

use App\Modules\Booking\Models\BoatBooking;
use App\Modules\Catalog\Models\BookingStatus;
use Illuminate\Contracts\Validation\Validator;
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
            'booking_status_id' => [
                'required',
                'integer',
                Rule::exists('booking_statuses', 'id')->where('active', true),
            ],
            'notes' => ['nullable', 'string'],
            'refunded_amount' => [
                Rule::requiredIf(fn (): bool => $this->isRefund()),
                'nullable',
                'numeric',
                'min:0',
            ],
        ];
    }

    /**
     * Ensure the refunded amount does not exceed the online deposit paid.
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                /** @var BoatBooking $booking */
                $booking = $this->route('booking');

                if ($this->isRefund() && (float) $this->input('refunded_amount') > (float) $booking->online_deposit) {
                    $validator->errors()->add('refunded_amount', 'The refunded amount cannot exceed the online deposit.');
                }
            },
        ];
    }

    /**
     * Determine whether the selected status is the refunded status.
     */
    private function isRefund(): bool
    {
        return BookingStatus::query()
            ->whereKey($this->input('booking_status_id'))
            ->value('slug') === 'refunded';
    }
}
