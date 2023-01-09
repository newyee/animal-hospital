<script setup lang="ts">
    import { reactive } from 'vue'
    import { useRouter } from 'vue-router'
    import { useHead } from '@vueuse/head'
    import useAuth from '@/hooks/useAuth.ts'
    import { APP_TITLE } from '@/config'
    import { LOGIN_TITLE } from '../config'
    import { LoginForm } from '@/types'
    import { AxiosError } from '@/libs/axios'
    import {
        FormButton,
        FormError,
        FormLabel,
        FormInput,
    } from '@/components/Form'

    interface LoginState {
        form: LoginForm
        errors: { [k: string]: string }
        isLoading: boolean
    }

    const router = useRouter()
    const state = reactive<LoginState>({
        form: { email: '', password: '' },
        errors: {},
        isLoading: false,
    })
    const { login } = useAuth()
    useHead({
        title: LOGIN_TITLE,
        titleTemplate: (title) => `${title} | ${APP_TITLE}`,
        meta: [{ name: 'description', content: `${LOGIN_TITLE} Page` }],
    })

    async function onSubmit() {
        state.errors = {}
        state.isLoading = true
        const error: AxiosError = await login(state.form)
        state.isLoading = false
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
            <FormLabel for="email">E-Mail</FormLabel>
            <FormInput
                v-model="state.form.email"
                type="email"
                placeholder="user@example.com"
                :has-error="!!state.errors?.email"
            />
            <FormError :message="state.errors?.email" />

            <FormLabel for="password">Password</FormLabel>
            <FormInput
                v-model="state.form.password"
                type="password"
                :has-error="!!state.errors?.email"
            />
            <FormError :message="state.errors?.password" />

            <div class="mt-6">
                <FormButton type="submit" :is-loading="state.isLoading">
                    Login
                </FormButton>
            </div>
            <div class="daisy-divider my-0" />
            <router-link to="/register" class="daisy-btn daisy-btn-outline">
                Register
            </router-link>
        </form>
    </div>
</template>
