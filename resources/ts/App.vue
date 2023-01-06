<script setup lang="ts">
    import AppLayout from '@/components/Layout/AppLayout.vue'
    import useAuth from '@/hooks/useAuth.ts'
    const store = useAuth()
</script>

<template>
    <AppLayout v-if="store.state.isFinished" :user="store.state.user" />
</template>
