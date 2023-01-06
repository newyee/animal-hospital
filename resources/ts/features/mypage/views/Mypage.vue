<script setup lang="ts">
    import { useHead } from '@vueuse/head'
    import { APP_TITLE } from '@/config'
    import { MYPAGE_TITLE } from '../config'

    useHead({
        title: MYPAGE_TITLE,
        titleTemplate: (title) => `${title} | ${APP_TITLE}`,
        meta: [{ name: 'description', content: `${MYPAGE_TITLE} Page` }],
    })
</script>

<template>
    <h2 class="text-3xl text-red-500">{{ MYPAGE_TITLE }}</h2>
</template>
