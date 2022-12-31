import { createRouter, createWebHistory } from 'vue-router'
import Home from '@/pages/Home.vue'

export default createRouter({
    history: createWebHistory(),
    routes: [
        {
            path: '/',
            component: Home,
        },
        {
            path: '/about',
            component: () => import('@/pages/About.vue'),
            meta: { layout: 'DashboardLayout' },
        },
        {
            path: '/contact',
            component: () => import('@/pages/Contact.vue'),
            meta: { layout: 'DashboardLayout' },
        },
    ],
})
