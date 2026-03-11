<template>
  <v-container class="py-12">
    <v-row justify="center">
      <v-col cols="12" md="7" lg="6">
        <v-card class="glass-card pa-8 fade-up">
          <div class="d-flex align-center gap-3 mb-6">
            <v-icon color="primary" size="32">mdi-account-plus</v-icon>
            <div>
              <h2 class="text-h5 font-weight-bold">Criar conta</h2>
              <p class="text-body-2 text-medium-emphasis mb-0">
                Leva menos de um minuto para começar.
              </p>
            </div>
          </div>

          <v-form @submit.prevent="handleSubmit">
            <v-text-field
              v-model="form.name"
              label="Nome completo"
              prepend-inner-icon="mdi-account-outline"
              :error-messages="errors.name"
              variant="outlined"
              class="mb-4"
            />
            <v-text-field
              v-model="form.email"
              label="E-mail"
              type="email"
              prepend-inner-icon="mdi-email-outline"
              :error-messages="errors.email"
              variant="outlined"
              class="mb-4"
            />
            <v-text-field
              v-model="form.password"
              label="Senha"
              type="password"
              prepend-inner-icon="mdi-lock-outline"
              :error-messages="errors.password"
              variant="outlined"
              class="mb-4"
            />
            <v-text-field
              v-model="form.password_confirmation"
              label="Confirmar senha"
              type="password"
              prepend-inner-icon="mdi-lock-check-outline"
              :error-messages="errors.password_confirmation"
              variant="outlined"
            />
            <v-btn
              class="mt-6"
              color="primary"
              size="large"
              block
              type="submit"
              :loading="loading"
            >
              Criar conta
            </v-btn>
          </v-form>
          <div class="text-body-2 text-medium-emphasis mt-4">
            Já tem conta?
            <router-link to="/login">Entrar</router-link>
          </div>
        </v-card>
      </v-col>
    </v-row>
  </v-container>
</template>

<script setup lang="ts">
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import Swal from 'sweetalert2'
import { registerSchema } from '../schemas/authSchemas'
import { useAuthStore } from '../stores/auth'

const router = useRouter()
const auth = useAuthStore()
const loading = ref(false)

const form = reactive({
  name: '',
  email: '',
  password: '',
  password_confirmation: ''
})

const errors = ref<Record<string, string>>({})

const validate = async () => {
  try {
    await registerSchema.validate(form, { abortEarly: false })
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
  const isValid = await validate()
  if (!isValid) return

  loading.value = true
  try {
    await auth.register({
      name: form.name,
      email: form.email,
      password: form.password,
      password_confirmation: form.password_confirmation
    })
    await Swal.fire({
      title: 'Cadastro criado!',
      text: 'Agora você pode acessar sua conta.',
      icon: 'success',
      confirmButtonColor: '#1B8F5A'
    })
    await router.push('/login')
  } catch (error: any) {
    await Swal.fire({
      title: 'Falha no cadastro',
      text: error.message || 'Não foi possível criar a conta.',
      icon: 'error',
      confirmButtonColor: '#1B8F5A'
    })
  } finally {
    loading.value = false
  }
}
</script>
