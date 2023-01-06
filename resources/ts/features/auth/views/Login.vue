<script setup lang="ts">
    import { reactive } from 'vue'
    import { useRouter } from 'vue-router'
    import { useHead } from '@vueuse/head'
    import useAuth from '@/hooks/useAuth.ts'
    import { APP_TITLE } from '@/config'
    import { LOGIN_TITLE } from '../config'
    import { LoginForm } from '@/types'
    import { AxiosError } from '@/libs/axios'

    interface LoginState {
        form: LoginForm
        errors: { [k: string]: string }
    }

    const router = useRouter()
    const state = reactive<LoginState>({
        form: { email: '', password: '' },
        errors: {},
    })
    const { login } = useAuth()
    useHead({
        title: LOGIN_TITLE,
        titleTemplate: (title) => `${title} | ${APP_TITLE}`,
        meta: [{ name: 'description', content: `${LOGIN_TITLE} Page` }],
    })

    async function onSubmit() {
        state.errors = {}
        const error: AxiosError = await login(state.form)
        if (error) {
            state.errors = error.response.data.errors
            return
        }
        router.push('/mypage')
    }
</script>

<template>
    <div class="w-96 daisy-card bg-base-100 mx-auto">
        <form method="POST" class="daisy-card-body" @submit.prevent="onSubmit">
            <label for="email" class="daisy-label">
                <span class="daisy-label-text">E-Mail</span>
            </label>
            <input
                v-model="state.form.email"
                type="text"
                placeholder="user@example.com"
                class="daisy-input daisy-input-bordered w-full"
                :class="{ 'daisy-input-error': !!state.errors?.email }"
            />
            <p v-if="!!state.errors?.email" class="text-red-500 text-xs mt-1">
                {{ state.errors?.email[0] }}
            </p>

            <label for="password" class="daisy-label">
                <span class="daisy-label-text">Password</span>
            </label>
            <input
                v-model="state.form.password"
                type="password"
                class="daisy-input daisy-input-bordered w-full"
                :class="{ 'daisy-input-error': !!state.errors?.password }"
            />
            <p
                v-if="!!state.errors?.password"
                class="text-red-500 text-xs mt-1"
            >
                {{ state.errors?.password[0] }}
            </p>

            <div class="mt-6">
                <button
                    type="submit"
                    class="daisy-btn w-full"
                    x-bind="submitLoading"
                >
                    Login
                </button>
            </div>
            <div class="daisy-divider my-0" />
            <router-link to="/register" class="daisy-btn daisy-btn-outline">
                Register
            </router-link>
        </form>
    </div>
</template>
