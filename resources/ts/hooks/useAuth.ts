import { reactive } from 'vue'
import { createGlobalState } from '@vueuse/core'
import { useAxios } from '@vueuse/integrations/useAxios'
import { TOKEN_STORE_NAME } from '@/config'
import axios, { AxiosError } from '@/libs/axios'
import { LoginForm, AuthorisationUser, User } from '@/types'

/**
 * https://vueuse.org/shared/createGlobalState/
 */
const useAuth = createGlobalState(() => {
    let state = reactive<{ user?: User; isFinished: boolean }>({
        isFinished: false,
    })

    async function me(): Promise<boolean> {
        if (!!state.user) {
            return true
        }

        const response = await useAxios<User>('/me', axios)
        state.isFinished = response?.isFinished?.value
        if (!!response?.data?.value) {
            state.user = response?.data?.value
        }

        return !!state.user
    }

    async function login(data: LoginForm): Promise<AxiosError | undefined> {
        const response = await useAxios<AuthorisationUser>(
            '/login',
            { method: 'POST', data },
            axios
        )
        if (!!response?.data?.value) {
            const authorisationUser = response.data.value
            state.user = authorisationUser.user
            localStorage.setItem(
                TOKEN_STORE_NAME,
                authorisationUser.authorisation.token
            )
        }
        return response.error.value as AxiosError
    }

    async function logout(): Promise<void> {
        const response = await useAxios<void>(
            '/logout',
            { method: 'DELETE' },
            axios
        )
        delete state.user
        localStorage.removeItem(TOKEN_STORE_NAME)
    }

    async function isLoggedIn(): Promise<boolean> {
        return !!state.user || (await me())
    }

    return {
        state,
        me,
        login,
        logout,
        isLoggedIn,
    }
})

export default useAuth
