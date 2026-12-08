<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Reservation;

use App\Enums\TimeSlot;
use App\Http\Requests\FailedValidationTrait;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StoreRequest extends FormRequest
{
    use FailedValidationTrait;

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'reserved_date' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:today',
            ],
            'time_slot' => [
                'required',
                Rule::enum(TimeSlot::class),
                Rule::unique('reservations', 'time_slot')
                    ->where('reserved_date', (string) $this->input('reserved_date', '')),
            ],
        ];
    }
}
