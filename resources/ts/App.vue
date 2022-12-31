<script setup lang="ts">
    import AppLayout from '@/components/Layout/AppLayout.vue'
</script>

<template>
    <nav>
        <router-link to="/"> Home </router-link> |
        <router-link to="/about"> About </router-link> |
        <router-link to="/contact"> Contact </router-link>
    </nav>
    <main>
        <AppLayout />
    </main>
</template>
