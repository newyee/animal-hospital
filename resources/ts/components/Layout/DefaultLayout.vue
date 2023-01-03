<script setup lang="ts">
    import GithubIcon from 'vue-material-design-icons/Github.vue'
    import { APP_TITLE } from '@/config'
</script>

<template>
    <div class="daisy-drawer daisy-drawer-mobile">
        <input
            id="app-drawer-sidemenu"
            type="checkbox"
            class="daisy-drawer-toggle"
        />
        <div class="daisy-drawer-content">
            <div
                class="daisy-sticky top-0 z-30 flex h-16 w-full justify-center bg-opacity-90 backdrop-blur transition-all duration-100 bg-base-100 text-base-content shadow-sm"
            >
                <nav class="daisy-navbar w-full">
                    <div class="daisy-navbar-start">
                        <router-link
                            to="/"
                            class="daisy-btn daisy-btn-ghost normal-case text-xl"
                            >{{ APP_TITLE }}</router-link
                        >
                    </div>
                    <div class="daisy-navbar-end gap-2">
                        <router-link
                            to="/login"
                            class="daisy-btn daisy-btn-outline"
                            >Login</router-link
                        >
                        <router-link
                            to="/register"
                            class="daisy-btn daisy-btn-warning"
                            >Register</router-link
                        >
                    </div>
                </nav>
            </div>
            <div class="px-6 xl:pr-2 pb-16">
                <slot />
            </div>
            <footer
                class="daisy-footer items-center p-4 bg-neutral text-neutral-content"
            >
                <div class="items-center grid-flow-col">
                    <p>Copyright © 2023 - All right reserved</p>
                </div>
                <div
                    class="grid-flow-col gap-4 md:place-self-center md:justify-self-end"
                >
                    <a
                        href="https://github.com/newyee/animal-hospital"
                        target="_blank"
                    >
                        <GithubIcon />
                    </a>
                </div>
            </footer>
        </div>
    </div>
</template>
