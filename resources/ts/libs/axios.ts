import axios, { AxiosHeaders, AxiosRequestConfig } from 'axios'
import { API_BASE_URL, TOKEN_STORE_NAME } from '@/config'

const instance = axios.create({
    baseURL: API_BASE_URL,
})
instance.interceptors.request.use((config: AxiosRequestConfig) => {
    if (config.headers) {
        ;(config.headers as AxiosHeaders).set(
            'Authorization',
            `Bearer ${localStorage.getItem(TOKEN_STORE_NAME)}`
        )
    }
    return config
})

export default instance
export { AxiosError } from 'axios'
