import axios, { AxiosError } from 'axios'

export class ApiError extends Error {
  constructor(message: string, public status?: number) {
    super(message)
    this.name = 'ApiError'
  }
}

export const api = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL || '/api/v1',
  timeout: 15000,
  headers: { Accept: 'application/json', 'Content-Type': 'application/json' }
})

api.interceptors.request.use(config => config)
api.interceptors.response.use(
  response => response,
  (error: unknown) => {
    if (axios.isAxiosError(error)) {
      const failure = error as AxiosError<{ message?: string }>
      return Promise.reject(new ApiError(
        failure.response?.data?.message || failure.message || 'Request failed',
        failure.response?.status
      ))
    }
    return Promise.reject(error)
  }
)
