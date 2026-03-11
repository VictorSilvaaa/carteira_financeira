<template>
  <v-container class="py-12">
    <v-row justify="center">
      <v-col cols="12" md="6" lg="5">
        <v-card class="glass-card pa-8 fade-up">
          <div class="d-flex align-center gap-3 mb-6">
            <v-icon color="primary" size="32">mdi-login</v-icon>
            <div>
              <h2 class="text-h5 font-weight-bold">Entrar</h2>
              <p class="text-body-2 text-medium-emphasis mb-0">
                Acesse sua carteira com segurança.
              </p>
            </div>
          </div>

          <v-form @submit.prevent="handleSubmit">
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
            />
            <v-btn
              class="mt-6"
              color="primary"
              size="large"
              block
              type="submit"
              :loading="loading"
            >
              Entrar
            </v-btn>
          </v-form>
          <div class="text-body-2 text-medium-emphasis mt-4">
            Ainda não tem conta?
            <router-link to="/register">Criar cadastro</router-link>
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
import { loginSchema } from '../schemas/authSchemas'
import { useAuthStore } from '../stores/auth'

const router = useRouter()
const auth = useAuthStore()
const loading = ref(false)

const form = reactive({
  email: '',
  password: ''
})

const errors = ref<{ email?: string; password?: string }>({})

const validate = async () => {
  try {
    await loginSchema.validate(form, { abortEarly: false })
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
    await auth.login({ email: form.email, password: form.password })
    await Swal.fire({
      title: 'Bem-vindo!',
      text: 'Login realizado com sucesso.',
      icon: 'success',
      confirmButtonColor: '#1B8F5A'
    })
    await router.push('/dashboard')
  } catch (error: any) {
    await Swal.fire({
      title: 'Falha no login',
      text: error.message || 'Não foi possível autenticar.',
      icon: 'error',
      confirmButtonColor: '#1B8F5A'
    })
  } finally {
    loading.value = false
  }
}
</script>
