import axios from 'axios'
import { API_BASE_URL, TOKEN_STORE_NAME } from '@/config'

const instance = axios.create({
    baseURL: API_BASE_URL,
    headers: {
        Authorization: `Bearer ${localStorage.getItem(TOKEN_STORE_NAME)}`,
    },
})

export default instance
export { AxiosError } from 'axios'
