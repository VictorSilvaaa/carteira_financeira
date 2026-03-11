import { defineStore } from 'pinia'
import { authService } from '../services/authService'
import type { AuthResponse, LoginPayload, RegisterPayload, User } from '../types/auth'
import router from '@/router'

const TOKEN_KEY = 'wallet_token'
const USER_KEY = 'wallet_user'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    token: localStorage.getItem(TOKEN_KEY) || '',
    user: JSON.parse(localStorage.getItem(USER_KEY) || 'null') as User | null
  }),
  getters: {
    isAuthenticated: (state) => Boolean(state.token)
  },
  actions: {
    async register(payload: RegisterPayload): Promise<User> {
      try {
        const user = await authService.register(payload)
        return user
      } catch (error) {
        throw error
      }
    },
    async login(payload: LoginPayload): Promise<AuthResponse> {
      try {
        const data = await authService.login(payload)
        this.token = data.token
        this.user = data.user
        localStorage.setItem(TOKEN_KEY, data.token)
        localStorage.setItem(USER_KEY, JSON.stringify(data.user))
        return data
      } catch (error) {
        throw error
      }
    },
    async fetchMe(): Promise<User> {
      try {
        const user = await authService.me()
        this.user = user
        localStorage.setItem(USER_KEY, JSON.stringify(user))
        return user
      } catch (error) {
        this.logoutLocal()
        throw error
      }
    },
    async logout(): Promise<void> {
      try {
        await authService.logout()
      } finally {
        this.logoutLocal()
      }
    },
    logoutLocal(): void {
      this.token = ''
      this.user = null
      localStorage.removeItem(TOKEN_KEY)
      localStorage.removeItem(USER_KEY)
      router.push('/login')
    }
  }
})
