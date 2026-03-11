<template>
  <v-container class="py-10">
    <v-row>
      <v-col cols="12">
        <v-card class="glass-card pa-6 fade-up">
          <div class="d-flex flex-wrap align-center justify-space-between gap-3 mb-4">
            <div>
              <div class="text-h6 font-weight-bold">Histórico completo</div>
              <div class="text-caption text-medium-emphasis">
                Todas as entradas, transferências e reversões registradas.
              </div>
            </div>
            <v-btn variant="tonal" color="primary" prepend-icon="mdi-refresh" @click="loadTransactions">
              Atualizar
            </v-btn>
          </div>

          <v-table density="comfortable">
            <thead>
              <tr>
                <th>ID</th>
                <th>Tipo</th>
                <th>Valor</th>
                <th>Participantes</th>
                <th>Status</th>
                <th>Data</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="transaction in transactions" :key="transaction.id">
                <td>#{{ transaction.id }}</td>
                <td>
                  <v-chip :color="typeColor(transaction.type)" variant="tonal" size="small">
                    {{ typeLabel(transaction.type) }}
                  </v-chip>
                </td>
                <td>R$ {{ formatCurrency(transaction.amount) }}</td>
                <td class="text-caption">{{ participantLabel(transaction) }}</td>
                <td>
                  <v-chip
                    :color="transaction.status === 'reversed' ? 'grey' : 'primary'"
                    variant="outlined"
                    size="small"
                  >
                    {{ transaction.status === 'reversed' ? 'Revertida' : 'Concluída' }}
                  </v-chip>
                </td>
                <td class="text-caption">{{ formatDate(transaction.created_at) }}</td>
                <td class="text-right">
                  <v-btn
                    v-if="transaction.status !== 'reversed'"
                    size="small"
                    variant="text"
                    color="primary"
                    prepend-icon="mdi-undo"
                    @click="requestReversal(transaction.id)"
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
import { onMounted, ref } from 'vue'
import Swal from 'sweetalert2'
import { walletService } from '../services/walletService'
import type { Transaction } from '../types/wallet'

const transactions = ref<Transaction[]>([])

const loadTransactions = async () => {
  try {
    transactions.value = await walletService.listTransactions()
  } catch (error: any) {
    await Swal.fire({
      title: 'Erro ao carregar',
      text: error.message || 'Não foi possível carregar as transações.',
      icon: 'error',
      confirmButtonColor: '#1B8F5A'
    })
  }
}

const requestReversal = async (transactionId: number) => {
  const result = await Swal.fire({
    title: 'Solicitar reversão',
    input: 'text',
    inputLabel: 'Motivo (opcional)',
    showCancelButton: true,
    confirmButtonText: 'Reverter',
    confirmButtonColor: '#1B8F5A',
    cancelButtonColor: '#9aa5a0'
  })

  if (!result.isConfirmed) return

  try {
    await walletService.reverse(transactionId, { reason: result.value || undefined })
    await loadTransactions()
    await Swal.fire({
      title: 'Reversão concluída',
      text: 'Transação revertida com sucesso.',
      icon: 'success',
      confirmButtonColor: '#1B8F5A'
    })
  } catch (error: any) {
    await Swal.fire({
      title: 'Erro na reversão',
      text: error.message || 'Não foi possível reverter a transação.',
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

const formatDate = (value: string) => {
  return new Date(value).toLocaleString('pt-BR')
}

onMounted(() => {
  loadTransactions()
})
</script>
