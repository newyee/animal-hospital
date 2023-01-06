import { ref, reactive, readonly } from 'vue'
import { useStorage } from '@vueuse/core'
import { useAxios } from '@vueuse/integrations/useAxios'
import { TOKEN_STORE_NAME } from '@/config'
import axios, { AxiosError } from '@/libs/axios'
import { LoginForm, AuthorisationUser, User } from '@/types'

export default function useAuth() {
    let state = reactive<{ user?: User; isFinished: boolean }>({
        isFinished: false,
    })

    const myToken = useStorage<string>(TOKEN_STORE_NAME, '', localStorage)

    async function me(): Promise<boolean> {
      if (!!state.user) {
        return true
      }

      const response = await useAxios('/me', axios)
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
            myToken.value = authorisationUser.authorisation.token
        }
        return response.error.value as AxiosError
    }

    async function logout(): Promise<void> {
      const response = await useAxios<void>(
        '/logout',
        { method: 'DELETE' },
        axios
      )
      myToken.value = ''
    }

    async function isLoggedIn(): Promise<boolean> {
      return !!state.user || (await me())
    }

    me()

    return {
      state,
      login,
      logout,
      isLoggedIn,
    }
}
