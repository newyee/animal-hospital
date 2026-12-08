export const RESERVATION_TITLE = 'Reservation' as string

/**
 * Mirrors App\Enums\TimeSlot on the backend.
 * The availability endpoint stays the source of truth for what is bookable.
 */
export const TIME_SLOTS: string[] = [
    '09:00',
    '10:00',
    '11:00',
    '14:00',
    '15:00',
    '16:00',
]
