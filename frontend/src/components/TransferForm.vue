<template>
  <v-form @submit.prevent="handleSubmit">
    <div class="text-subtitle-2 font-weight-bold mb-3">Transferência</div>
    <v-text-field
      v-model="recipientEmail"
      label="E-mail do destinatário"
      prepend-inner-icon="mdi-email-send-outline"
      :error-messages="errors.recipient_email"
      variant="outlined"
      density="comfortable"
      autocomplete="email"
    />
    <v-text-field
      v-model="amountDisplay"
      label="Valor (ex: 80,00)"
      prepend-inner-icon="mdi-swap-horizontal"
      :error-messages="errors.amount"
      variant="outlined"
      density="comfortable"
      inputmode="decimal"
      autocomplete="off"
      prefix="R$"
      @keydown="handleMoneyKeydown"
    />
    <v-text-field
      v-model="description"
      label="Descrição (opcional)"
      prepend-inner-icon="mdi-text"
      :error-messages="errors.description"
      variant="outlined"
      density="comfortable"
    />
    <v-btn
      color="primary"
      type="submit"
      block
      :loading="loading"
      prepend-icon="mdi-send"
    >
      Transferir
    </v-btn>
  </v-form>
</template>

<script setup lang="ts">
import { computed, ref } from 'vue'
import Swal from 'sweetalert2'
import { transferSchema } from '../schemas/walletSchemas'
import { walletService } from '../services/walletService'
import { digitsToAmount, formatMoneyDisplay, handleMoneyKeydown } from '../utils/money'

const emit = defineEmits<{
  (event: 'success'): void
}>()

const recipientEmail = ref('')
const amountRaw = ref('')
const amount = ref('')
const description = ref('')
const errors = ref<Record<string, string>>({})
const loading = ref(false)

const amountDisplay = computed({
  get: () => amountRaw.value,
  set: (value: string) => {
    const digits = value.replace(/\D/g, '')
    if (!digits) {
      amountRaw.value = ''
      amount.value = ''
      return
    }
    const amountValue = digitsToAmount(digits)
    amountRaw.value = formatMoneyDisplay(amountValue)
    amount.value = amountValue.toFixed(2)
  }
})

const validateForm = async () => {
  try {
    await transferSchema.validate(
      {
        recipient_email: recipientEmail.value,
        amount: amount.value,
        description: description.value
      },
      { abortEarly: false }
    )
    errors.value = {}
    return true
  } catch (err: any) {
    const validationErrors: Record<string, string> = {}
    err.inner?.forEach((issue: { path: string; message: string }) => {
      validationErrors[issue.path] = issue.message
    })
    errors.value = validationErrors
    return false
  }
}

const handleSubmit = async () => {
  const isValid = await validateForm()
  if (!isValid) return

  loading.value = true
  try {
    await walletService.transfer({
      recipient_email: recipientEmail.value,
      amount: amount.value,
      description: description.value
    })
    recipientEmail.value = ''
    amount.value = ''
    amountRaw.value = ''
    description.value = ''
    emit('success')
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
    loading.value = false
  }
}
</script>
