<script setup lang="ts">
    import { useHead } from '@vueuse/head'
    import { APP_TITLE } from '@/config'
    import { HOME_TITLE } from '../config'

    useHead({
        title: HOME_TITLE,
        titleTemplate: (title) => `${title} | ${APP_TITLE}`,
        meta: [{ name: 'description', content: `${HOME_TITLE} Page` }],
    })
</script>

<template>
    <h2>{{ HOME_TITLE }}</h2>
</template>
