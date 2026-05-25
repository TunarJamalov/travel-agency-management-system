<?php

namespace App\Http\Requests;

use App\Models\Booking;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_id' => ['required', 'exists:customers,id'],
            'tour_package_id' => ['required', 'exists:tour_packages,id'],
            'travelers_count' => ['required', 'integer', 'min:1', 'max:20'],
            'total_price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in([
                Booking::STATUS_PENDING,
                Booking::STATUS_CONFIRMED,
                Booking::STATUS_CANCELLED,
            ])],
            'notes' => ['nullable', 'string'],
        ];
    }
}
