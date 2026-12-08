export interface LoginForm {
    email: string
    password: string
}

export interface User {
    id?: number
    email?: string
}

export interface Authorisation {
    token: string
    type: 'bearer'
}

export interface AuthorisationUser {
    user: User
    authorisation: Authorisation
}

export interface Reservation {
    id: number
    reserved_date: string
    time_slot: string
    created_at: string | null
}

export interface ReservationForm {
    reserved_date: string
    time_slot: string
}

export interface SlotAvailability {
    time_slot: string
    available: boolean
}

export interface Availability {
    date: string
    slots: SlotAvailability[]
}
