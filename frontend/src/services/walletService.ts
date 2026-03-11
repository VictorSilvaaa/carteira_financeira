import { api, getErrorMessage } from './apiService'
import type {
  BalanceResponse,
  DepositPayload,
  ReversalPayload,
  Transaction,
  TransferPayload
} from '../types/wallet'

export const walletService = {
  async getBalance(): Promise<BalanceResponse> {
    try {
      const { data } = await api.get<BalanceResponse>('/wallet/balance')
      return data
    } catch (error) {
      throw new Error(getErrorMessage(error))
    }
  },

  async deposit(payload: DepositPayload): Promise<Transaction> {
    try {
      const { data } = await api.post<{ transaction: Transaction }>('/wallet/deposit', payload)
      return data.transaction
    } catch (error) {
      throw new Error(getErrorMessage(error))
    }
  },

  async transfer(payload: TransferPayload): Promise<Transaction> {
    try {
      const { data } = await api.post<{ transaction: Transaction }>('/wallet/transfer', payload)
      return data.transaction
    } catch (error) {
      throw new Error(getErrorMessage(error))
    }
  },

  async listTransactions(): Promise<Transaction[]> {
    try {
      const { data } = await api.get<{ transactions: Transaction[] }>('/wallet/transactions')
      return data.transactions
    } catch (error) {
      throw new Error(getErrorMessage(error))
    }
  },

  async reverse(transactionId: number, payload: ReversalPayload): Promise<Transaction> {
    try {
      const { data } = await api.post<{ transaction: Transaction }>(
        `/wallet/transactions/${transactionId}/reverse`,
        payload
      )
      return data.transaction
    } catch (error) {
      throw new Error(getErrorMessage(error))
    }
  }
}
