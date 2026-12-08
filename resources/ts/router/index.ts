import { createRouter, createWebHistory } from 'vue-router'
import Home from '@/pages/Home.vue'
import useAuth from '@/hooks/useAuth'

const router = createRouter({
    history: createWebHistory(),
    routes: [
        {
            path: '/',
            component: Home,
        },
        {
            path: '/login',
            component: () => import('@/pages/Login.vue'),
            meta: { layout: 'Auth', requiresAuth: false },
        },
        {
            path: '/register',
            component: () => import('@/pages/Register.vue'),
            meta: { layout: 'Auth', requiresAuth: false },
        },
        {
            path: '/mypage',
            component: () => import('@/pages/Mypage.vue'),
            meta: { layout: 'Dashboard', requiresAuth: true },
        },
        {
            path: '/reservation',
            component: () => import('@/pages/Reservation.vue'),
            meta: { layout: 'Dashboard', requiresAuth: true },
        },
        {
            path: '/about',
            component: () => import('@/pages/About.vue'),
            meta: { layout: 'Dashboard', requiresAuth: true },
        },
        {
            path: '/contact',
            component: () => import('@/pages/Contact.vue'),
            meta: { layout: 'Dashboard', requiresAuth: true },
        },
    ],
})

router.beforeEach(async (to, _, next) => {
    const isAuth = await useAuth().isLoggedIn()
    if (
        to.matched.some(
            (record) =>
                record.meta.requiresAuth != undefined &&
                record.meta.requiresAuth
        ) &&
        !isAuth
    ) {
        next({ path: '/login' })
    } else if (
        to.matched.some(
            (record) =>
                record.meta.requiresAuth != undefined &&
                !record.meta.requiresAuth
        ) &&
        isAuth
    ) {
        next({ path: '/mypage' })
    } else {
        next()
    }
})
export default router
