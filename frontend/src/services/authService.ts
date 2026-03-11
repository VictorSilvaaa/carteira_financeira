import { api, getErrorMessage } from './apiService'
import type { AuthResponse, LoginPayload, RegisterPayload, User } from '../types/auth'

export const authService = {
  async register(payload: RegisterPayload): Promise<User> {
    try {
      const { data } = await api.post<{ user: User }>('/auth/register', payload)
      return data.user
    } catch (error) {
      throw new Error(getErrorMessage(error))
    }
  },

  async login(payload: LoginPayload): Promise<AuthResponse> {
    try {
      const { data } = await api.post<AuthResponse>('/auth/login', payload)
      return data
    } catch (error) {
      throw new Error(getErrorMessage(error))
    }
  },

  async me(): Promise<User> {
    try {
      const { data } = await api.get<{ user: User }>('/auth/me')
      return data.user
    } catch (error) {
      throw new Error(getErrorMessage(error))
    }
  },

  async logout(): Promise<void> {
    try {
      await api.post('/auth/logout')
    } catch (error) {
      throw new Error(getErrorMessage(error))
    }
  }
}
