<template>
  <v-container class="py-10">
    <v-row class="fade-up">
      <v-col cols="12" md="5">
        <v-card class="glass-card pa-6">
          <div class="d-flex justify-space-between align-center">
            <div>
              <div class="text-overline text-medium-emphasis">Saldo Disponível</div>
              <div class="text-h4 font-weight-bold mt-2">
                {{ formattedBalance }}
              </div>
              <div class="text-caption text-medium-emphasis mt-2">
                Atualizado agora mesmo
              </div>
            </div>
            <v-icon color="primary" size="40">mdi-wallet</v-icon>
          </div>
        </v-card>
      </v-col>
      <v-col cols="12" md="7">
        <v-card class="glass-card pa-6">
          <div class="d-flex align-center gap-3 mb-4">
            <v-icon color="primary" size="28">mdi-lightning-bolt</v-icon>
            <div>
              <div class="text-subtitle-1 font-weight-bold">Ações rápidas</div>
              <div class="text-caption text-medium-emphasis">
                Deposite ou transfira sem sair do painel.
              </div>
            </div>
          </div>
          <v-row>
            <v-col cols="12" md="6">
              <v-form @submit.prevent="handleDeposit">
                <div class="text-subtitle-2 font-weight-bold mb-3">Depósito</div>
                <v-text-field
                  v-model="depositForm.amount"
                  label="Valor (ex: 120.00)"
                  prepend-inner-icon="mdi-cash-plus"
                  :error-messages="depositErrors.amount"
                  variant="outlined"
                  density="comfortable"
                />
                <v-text-field
                  v-model="depositForm.description"
                  label="Descrição (opcional)"
                  prepend-inner-icon="mdi-text"
                  :error-messages="depositErrors.description"
                  variant="outlined"
                  density="comfortable"
                />
                <v-btn
                  color="primary"
                  type="submit"
                  block
                  :loading="depositLoading"
                  prepend-icon="mdi-plus-circle"
                >
                  Depositar
                </v-btn>
              </v-form>
            </v-col>
            <v-col cols="12" md="6">
              <v-form @submit.prevent="handleTransfer">
                <div class="text-subtitle-2 font-weight-bold mb-3">Transferência</div>
                <v-text-field
                  v-model="transferForm.recipient_email"
                  label="E-mail do destinatário"
                  prepend-inner-icon="mdi-email-send-outline"
                  :error-messages="transferErrors.recipient_email"
                  variant="outlined"
                  density="comfortable"
                />
                <v-text-field
                  v-model="transferForm.amount"
                  label="Valor (ex: 80.00)"
                  prepend-inner-icon="mdi-swap-horizontal"
                  :error-messages="transferErrors.amount"
                  variant="outlined"
                  density="comfortable"
                />
                <v-text-field
                  v-model="transferForm.description"
                  label="Descrição (opcional)"
                  prepend-inner-icon="mdi-text"
                  :error-messages="transferErrors.description"
                  variant="outlined"
                  density="comfortable"
                />
                <v-btn
                  color="primary"
                  type="submit"
                  block
                  :loading="transferLoading"
                  prepend-icon="mdi-send"
                >
                  Transferir
                </v-btn>
              </v-form>
            </v-col>
          </v-row>
        </v-card>
      </v-col>
    </v-row>

    <v-row class="mt-8">
      <v-col cols="12">
        <v-card class="glass-card pa-6">
          <div class="d-flex align-center justify-space-between mb-4">
            <div>
              <div class="text-subtitle-1 font-weight-bold">Últimas movimentações</div>
              <div class="text-caption text-medium-emphasis">
                Clique em uma transação para reverter se necessário.
              </div>
            </div>
            <v-btn variant="text" color="primary" to="/transactions" append-icon="mdi-arrow-right">
              Ver todas
            </v-btn>
          </div>
          <v-table density="comfortable">
            <thead>
              <tr>
                <th>Tipo</th>
                <th>Valor</th>
                <th>Participante</th>
                <th>Status</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="transaction in recentTransactions" :key="transaction.id">
                <td>
                  <v-chip :color="typeColor(transaction.type)" variant="tonal" size="small">
                    {{ typeLabel(transaction.type) }}
                  </v-chip>
                </td>
                <td>R$ {{ formatCurrency(transaction.amount) }}</td>
                <td class="text-caption">
                  {{ participantLabel(transaction) }}
                </td>
                <td>
                  <v-chip
                    :color="transaction.status === 'reversed' ? 'grey' : 'primary'"
                    variant="outlined"
                    size="small"
                  >
                    {{ transaction.status === 'reversed' ? 'Revertida' : 'Concluída' }}
                  </v-chip>
                </td>
                <td class="text-right">
                  <v-btn
                    v-if="transaction.status !== 'reversed'"
                    size="small"
                    variant="text"
                    color="primary"
                    prepend-icon="mdi-undo"
                    @click="handleReverse(transaction.id)"
                  >
                    Reverter
                  </v-btn>
                </td>
              </tr>
            </tbody>
          </v-table>
        </v-card>
      </v-col>
    </v-row>
  </v-container>
</template>

<script setup lang="ts">
import { computed, onMounted, reactive, ref } from 'vue'
import Swal from 'sweetalert2'
import { walletService } from '../services/walletService'
import { depositSchema, transferSchema } from '../schemas/walletSchemas'
import type { BalanceResponse, Transaction } from '../types/wallet'

const balance = ref<BalanceResponse | null>(null)
const transactions = ref<Transaction[]>([])
const depositLoading = ref(false)
const transferLoading = ref(false)

const depositForm = reactive({
  amount: '',
  description: ''
})

const transferForm = reactive({
  recipient_email: '',
  amount: '',
  description: ''
})

const depositErrors = ref<Record<string, string>>({})
const transferErrors = ref<Record<string, string>>({})

const formattedBalance = computed(() => {
  if (!balance.value) return 'R$ 0,00'
  return `R$ ${formatCurrency(balance.value.balance)}`
})

const recentTransactions = computed(() => transactions.value.slice(0, 6))

const loadData = async () => {
  try {
    balance.value = await walletService.getBalance()
    transactions.value = await walletService.listTransactions()
  } catch (error: any) {
    await Swal.fire({
      title: 'Falha ao carregar dados',
      text: error.message || 'Tente novamente em instantes.',
      icon: 'error',
      confirmButtonColor: '#1B8F5A'
    })
  }
}

const validateForm = async (
  schema: any,
  form: Record<string, string>,
  errorsRef: typeof depositErrors
) => {
  try {
    await schema.validate(form, { abortEarly: false })
    errorsRef.value = {}
    return true
  } catch (err: any) {
    const validationErrors: Record<string, string> = {}
    err.inner?.forEach((issue: { path: string; message: string }) => {
      validationErrors[issue.path] = issue.message
    })
    errorsRef.value = validationErrors
    return false
  }
}

const handleDeposit = async () => {
  const isValid = await validateForm(depositSchema, depositForm, depositErrors)
  if (!isValid) return

  depositLoading.value = true
  try {
    await walletService.deposit({
      amount: depositForm.amount,
      description: depositForm.description
    })
    depositForm.amount = ''
    depositForm.description = ''
    await loadData()
    await Swal.fire({
      title: 'Depósito concluído',
      text: 'Saldo atualizado com sucesso.',
      icon: 'success',
      confirmButtonColor: '#1B8F5A'
    })
  } catch (error: any) {
    await Swal.fire({
      title: 'Erro no depósito',
      text: error.message || 'Não foi possível realizar o depósito.',
      icon: 'error',
      confirmButtonColor: '#1B8F5A'
    })
  } finally {
    depositLoading.value = false
  }
}

const handleTransfer = async () => {
  const isValid = await validateForm(transferSchema, transferForm, transferErrors)
  if (!isValid) return

  transferLoading.value = true
  try {
    await walletService.transfer({
      recipient_email: transferForm.recipient_email,
      amount: transferForm.amount,
      description: transferForm.description
    })
    transferForm.recipient_email = ''
    transferForm.amount = ''
    transferForm.description = ''
    await loadData()
    await Swal.fire({
      title: 'Transferência enviada',
      text: 'Seu saldo foi atualizado.',
      icon: 'success',
      confirmButtonColor: '#1B8F5A'
    })
  } catch (error: any) {
    await Swal.fire({
      title: 'Erro na transferência',
      text: error.message || 'Não foi possível transferir.',
      icon: 'error',
      confirmButtonColor: '#1B8F5A'
    })
  } finally {
    transferLoading.value = false
  }
}

const handleReverse = async (transactionId: number) => {
  const result = await Swal.fire({
    title: 'Deseja reverter?',
    text: 'Essa operação criará uma transação de reversão.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#1B8F5A',
    cancelButtonColor: '#9aa5a0',
    confirmButtonText: 'Sim, reverter'
  })

  if (!result.isConfirmed) return

  try {
    await walletService.reverse(transactionId, {})
    await loadData()
    await Swal.fire({
      title: 'Reversão realizada',
      text: 'Transação revertida com sucesso.',
      icon: 'success',
      confirmButtonColor: '#1B8F5A'
    })
  } catch (error: any) {
    await Swal.fire({
      title: 'Erro ao reverter',
      text: error.message || 'Não foi possível reverter.',
      icon: 'error',
      confirmButtonColor: '#1B8F5A'
    })
  }
}

const typeLabel = (type: Transaction['type']) => {
  if (type === 'deposit') return 'Depósito'
  if (type === 'transfer') return 'Transferência'
  return 'Reversão'
}

const typeColor = (type: Transaction['type']) => {
  if (type === 'deposit') return 'green'
  if (type === 'transfer') return 'blue'
  return 'grey'
}

const participantLabel = (transaction: Transaction) => {
  if (transaction.type === 'deposit') return transaction.to_user?.email || '-'
  if (transaction.type === 'transfer') return `${transaction.from_user?.email} → ${transaction.to_user?.email}`
  return 'Reversão automática'
}

const formatCurrency = (value: string) => {
  const amount = Number(value)
  return amount.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 })
}

onMounted(() => {
  loadData()
})
</script>
