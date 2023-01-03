<script setup lang="ts">
    import { useHead } from '@vueuse/head'
    import { APP_TITLE } from '@/config'

    const pageTitle = 'Contact'

    useHead({
        title: pageTitle,
        titleTemplate: (title) => `${title} | ${APP_TITLE}`,
        meta: [{ name: 'description', content: `${pageTitle} Page` }],
    })
</script>

<template>
    <h2>{{ pageTitle }}</h2>
</template>
