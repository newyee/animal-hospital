import { reactive } from 'vue'
import { createGlobalState } from '@vueuse/core'
import { useAxios } from '@vueuse/integrations/useAxios'
import axios, { AxiosError } from '@/libs/axios'
import {
    Availability,
    Reservation,
    ReservationForm,
    SlotAvailability,
} from '@/types'

/**
 * https://vueuse.org/shared/createGlobalState/
 */
const useReservation = createGlobalState(() => {
    const state = reactive<{
        reservations: Reservation[]
        slots: SlotAvailability[]
        isLoading: boolean
    }>({
        reservations: [],
        slots: [],
        isLoading: false,
    })

    async function fetchReservations(): Promise<void> {
        state.isLoading = true
        const response = await useAxios<Reservation[]>('/reservations', axios)
        state.isLoading = false
        if (response?.data?.value) {
            state.reservations = response.data.value
        }
    }

    async function fetchAvailability(date: string): Promise<void> {
        const response = await useAxios<Availability>(
            `/reservations/availability?date=${date}`,
            axios
        )
        state.slots = response?.data?.value?.slots ?? []
    }

    async function createReservation(
        data: ReservationForm
    ): Promise<AxiosError | undefined> {
        state.isLoading = true
        const response = await useAxios<Reservation>(
            '/reservations',
            { method: 'POST', data },
            axios
        )
        state.isLoading = false
        if (response?.data?.value) {
            await fetchReservations()
            await fetchAvailability(data.reserved_date)
        }
        return response.error.value as AxiosError
    }

    async function cancelReservation(
        id: number
    ): Promise<AxiosError | undefined> {
        const response = await useAxios<void>(
            `/reservations/${id}`,
            { method: 'DELETE' },
            axios
        )
        if (!response.error.value) {
            state.reservations = state.reservations.filter(
                (reservation) => reservation.id !== id
            )
        }
        return response.error.value as AxiosError
    }

    return {
        state,
        fetchReservations,
        fetchAvailability,
        createReservation,
        cancelReservation,
    }
})

export default useReservation
