export interface BalanceResponse {
  balance: string
  balance_cents: number
}

export interface UserSummary {
  id: number
  name: string
  email: string
}

export type TransactionType = 'deposit' | 'transfer' | 'reversal'
export type TransactionStatus = 'completed' | 'reversed'

export interface Transaction {
  id: number
  type: TransactionType
  status: TransactionStatus
  amount: string
  amount_cents: number
  from_user: UserSummary | null
  to_user: UserSummary | null
  reversal_of_transaction_id: number | null
  reversal_transaction_id: number | null
  reversed_at: string | null
  description: string | null
  created_at: string
}

export interface DepositPayload {
  amount: string
  description?: string
}

export interface TransferPayload {
  recipient_email: string
  amount: string
  description?: string
}

export interface ReversalPayload {
  reason?: string
}
