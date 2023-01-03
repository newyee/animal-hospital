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
            path: '/login',
            component: () => import('@/pages/Login.vue'),
            meta: { layout: 'Auth' },
        },
        {
            path: '/register',
            component: () => import('@/pages/Register.vue'),
            meta: { layout: 'Auth' },
        },
        {
            path: '/about',
            component: () => import('@/pages/About.vue'),
            meta: { layout: 'Dashboard' },
        },
        {
            path: '/contact',
            component: () => import('@/pages/Contact.vue'),
            meta: { layout: 'Dashboard' },
        },
    ],
})
