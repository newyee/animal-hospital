<script setup lang="ts">
    import { useHead } from '@vueuse/head'
    import { APP_TITLE } from '@/config'
    import { REGISTER_TITLE } from '../config'

    useHead({
        title: REGISTER_TITLE,
        titleTemplate: (title) => `${title} | ${APP_TITLE}`,
        meta: [{ name: 'description', content: `${REGISTER_TITLE} Page` }],
    })
</script>

<template>
    <div class="w-96 daisy-card bg-base-100 mx-auto">
        <form method="POST" x-data="{}" class="daisy-card-body">
            <label for="email" class="daisy-label">
                <span class="daisy-label-text">E-Mail</span>
            </label>
            <input
                name="email"
                type="text"
                placeholder="user@example.com"
                class="daisy-input daisy-input-bordered w-full"
            />

            <label for="password" class="daisy-label">
                <span class="daisy-label-text">Password</span>
            </label>
            <input
                name="password"
                type="password"
                class="daisy-input daisy-input-bordered w-full"
            />

            <label for="password" class="daisy-label">
                <span class="daisy-label-text">Password Confirmation</span>
            </label>
            <input
                name="password_confirmation"
                type="password"
                class="daisy-input daisy-input-bordered w-full"
            />
            <div class="mt-6">
                <button
                    type="submit"
                    class="daisy-btn w-full"
                    x-bind="submitLoading"
                >
                    Register
                </button>
            </div>
            <div class="daisy-divider my-0" />
            <router-link to="/login" class="daisy-btn daisy-btn-outline">
                Login
            </router-link>
        </form>
    </div>
</template>
