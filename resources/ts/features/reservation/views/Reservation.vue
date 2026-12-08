<script setup lang="ts">
    import { computed, onMounted, reactive, watch } from 'vue'
    import { useHead } from '@vueuse/head'
    import useReservation from '@/hooks/useReservation'
    import { APP_TITLE } from '@/config'
    import { RESERVATION_TITLE, TIME_SLOTS } from '../config'
    import { ReservationForm } from '@/types'
    import { AxiosError } from '@/libs/axios'
    import { FormButton, FormError, FormLabel } from '@/components/Form'

    interface ReservationState {
        form: ReservationForm
        errors: { [k: string]: string }
        cancelError: string
    }

    const today = new Date().toISOString().slice(0, 10)
    const state = reactive<ReservationState>({
        form: { reserved_date: today, time_slot: '' },
        errors: {},
        cancelError: '',
    })
    const {
        state: reservationState,
        fetchReservations,
        fetchAvailability,
        createReservation,
        cancelReservation,
    } = useReservation()

    useHead({
        title: RESERVATION_TITLE,
        titleTemplate: (title) => `${title} | ${APP_TITLE}`,
        meta: [{ name: 'description', content: `${RESERVATION_TITLE} Page` }],
    })

    const slots = computed(() =>
        reservationState.slots.length > 0
            ? reservationState.slots
            : TIME_SLOTS.map((slot) => ({ time_slot: slot, available: true }))
    )

    onMounted(async () => {
        await fetchReservations()
        await fetchAvailability(state.form.reserved_date)
    })

    watch(
        () => state.form.reserved_date,
        async (date) => {
            state.form.time_slot = ''
            if (date) {
                await fetchAvailability(date)
            }
        }
    )

    function selectSlot(slot: string) {
        state.form.time_slot = slot
    }

    async function onSubmit() {
        state.errors = {}
        if (!state.form.time_slot) {
            state.errors = { time_slot: 'Please select a time slot.' }
            return
        }
        const error: AxiosError = await createReservation(state.form)
        if (error) {
            state.errors = error.response.data.errors
            return
        }
        state.form.time_slot = ''
    }

    async function onCancel(id: number) {
        state.cancelError = ''
        const error = await cancelReservation(id)
        if (error) {
            state.cancelError =
                'Could not cancel the reservation. Please try again.'
            return
        }
        await fetchAvailability(state.form.reserved_date)
    }
</script>

<template>
    <h2 class="text-3xl mb-6">{{ RESERVATION_TITLE }}</h2>

    <div class="daisy-card bg-base-100 shadow-md max-w-xl mb-10">
        <form class="daisy-card-body" @submit.prevent="onSubmit">
            <FormLabel for="reserved_date">Date</FormLabel>
            <input
                id="reserved_date"
                v-model="state.form.reserved_date"
                type="date"
                :min="today"
                class="daisy-input daisy-input-bordered w-full"
                :class="{ 'daisy-input-error': !!state.errors?.reserved_date }"
            />
            <FormError :message="state.errors?.reserved_date" />

            <FormLabel for="time_slot">Time</FormLabel>
            <div class="flex flex-wrap gap-2">
                <button
                    v-for="slot in slots"
                    :key="slot.time_slot"
                    type="button"
                    class="daisy-btn daisy-btn-sm"
                    :class="
                        state.form.time_slot === slot.time_slot
                            ? 'daisy-btn-primary'
                            : 'daisy-btn-outline'
                    "
                    :disabled="!slot.available"
                    @click="selectSlot(slot.time_slot)"
                >
                    {{ slot.time_slot }}
                </button>
            </div>
            <FormError :message="state.errors?.time_slot" />

            <div class="mt-6">
                <FormButton
                    type="submit"
                    :is-loading="reservationState.isLoading"
                >
                    Book
                </FormButton>
            </div>
        </form>
    </div>

    <h3 class="text-2xl mb-4">My reservations</h3>
    <FormError :message="state.cancelError" class="mb-4" />
    <p v-if="reservationState.reservations.length === 0" class="text-sm">
        No reservations yet.
    </p>
    <div v-else class="overflow-x-auto max-w-xl">
        <table class="daisy-table w-full">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Time</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <tr
                    v-for="reservation in reservationState.reservations"
                    :key="reservation.id"
                >
                    <td>{{ reservation.reserved_date }}</td>
                    <td>{{ reservation.time_slot }}</td>
                    <td class="text-right">
                        <button
                            type="button"
                            class="daisy-btn daisy-btn-sm daisy-btn-ghost text-red-500"
                            @click="onCancel(reservation.id)"
                        >
                            Cancel
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
