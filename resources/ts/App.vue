<script setup lang="ts">
    import { provide } from 'vue'
    import AppLayout from '@/components/Layout/AppLayout.vue'
    import useAuth from '@/hooks/useAuth.ts'

    const authStore = useAuth()
    provide('auth', authStore)
</script>

<template>
    <AppLayout v-if="authStore.state.isFinished" :user="authStore.state.user" />
</template>
