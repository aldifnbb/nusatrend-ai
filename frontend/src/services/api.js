import axios from 'axios'

export const session = {
  get: () => sessionStorage.getItem('nusatrend.session'),
  start: (token) => sessionStorage.setItem('nusatrend.session', token),
  end: () => sessionStorage.removeItem('nusatrend.session'),
}
const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL || '/api/v1',
  timeout: 35000,
  headers: { Accept: 'application/json' },
})
api.interceptors.request.use((config) => {
  const token = session.get()
  if (token) config.headers.Authorization = 'Bearer ' + token
  return config
})
api.interceptors.response.use(
  (response) => {
    if (response.data?.success !== true) throw new Error('Periksa alamat API NusaTrend.')
    return response.data.data
  },
  (error) => {
    if (axios.isCancel(error)) return Promise.reject(error)
    if (error.response?.status === 401 && session.get()) {
      session.end()
      window.location.replace('/masuk?expired=1')
    }
    const body = error.response?.data
    const issue = Object.values(body?.errors || {}).flat()[0]
    return Promise.reject(
      new Error(
        issue || body?.message || 'Tidak bisa terhubung ke server. Periksa koneksi dan coba lagi.',
      ),
    )
  },
)
export default api
