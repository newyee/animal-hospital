<?php

declare(strict_types=1);

namespace App\Http\Resources\Reservation;

use Illuminate\Http\Resources\Json\JsonResource;
use JsonSerializable;

final class ReservationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'reserved_date' => $this->reserved_date->format('Y-m-d'),
            'time_slot' => $this->time_slot->value,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
