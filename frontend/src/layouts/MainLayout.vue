<template>
  <v-app class="wallet-app">
    <v-navigation-drawer
      v-model="drawer"
      temporary
      color="white"
      class="glass-card"
    >
      <v-list>
        <v-list-item class="py-4">
          <div class="d-flex flex-column">
            <span class="soft-pill mb-2">Carteira</span>
            <span class="text-h6 font-weight-bold">Fluxo Verde</span>
            <span class="text-caption text-medium-emphasis">Controle financeiro</span>
          </div>
        </v-list-item>
        <v-divider />
        <v-list-item
          v-for="item in visibleItems"
          :key="item.title"
          :to="item.to"
          :prepend-icon="item.icon"
          class="py-3"
        >
          <v-list-item-title>{{ item.title }}</v-list-item-title>
        </v-list-item>
      </v-list>
    </v-navigation-drawer>

    <v-app-bar color="transparent" elevation="0" class="px-4">
      <v-app-bar-nav-icon v-if="display.smAndDown" @click="drawer = !drawer" />
      <div class="d-flex align-center gap-4">
        <v-icon color="primary" size="28">mdi-wallet</v-icon>
        <span class="text-subtitle-1 font-weight-bold">Fluxo Verde</span>
      </div>
      <v-spacer />
      <div v-if="display.mdAndUp" class="d-flex align-center gap-2">
        <v-btn
          v-for="item in visibleItems"
          :key="item.title"
          :to="item.to"
          variant="text"
          color="primary"
          class="text-none"
          :prepend-icon="item.icon"
        >
          {{ item.title }}
        </v-btn>
      </div>
      <v-btn
        v-if="auth.isAuthenticated"
        class="ml-3"
        variant="tonal"
        color="primary"
        prepend-icon="mdi-logout"
        @click="handleLogout"
      >
        Sair
      </v-btn>
    </v-app-bar>

    <v-main class="pb-12">
      <router-view />
    </v-main>
  </v-app>
</template>

<script setup lang="ts">
import { computed, ref } from 'vue'
import { useDisplay } from 'vuetify'
import { useAuthStore } from '../stores/auth'
import Swal from 'sweetalert2'

const drawer = ref(false)
const display = useDisplay()
const auth = useAuthStore()

const items = [
  { title: 'Início', icon: 'mdi-home', to: '/', guestOnly: true },
  { title: 'Entrar', icon: 'mdi-login', to: '/login', guestOnly: true },
  { title: 'Cadastrar', icon: 'mdi-account-plus', to: '/register', guestOnly: true },
  { title: 'Dashboard', icon: 'mdi-chart-areaspline', to: '/dashboard', authOnly: true },
  { title: 'Transações', icon: 'mdi-receipt-text', to: '/transactions', authOnly: true }
]

const visibleItems = computed(() =>
  items.filter(item => {
    if (item.authOnly) return auth.isAuthenticated
    if (item.guestOnly) return !auth.isAuthenticated
    return true
  })
)

const handleLogout = async () => {
  try {
    await auth.logout()
    await Swal.fire({
      title: 'Sessão encerrada',
      text: 'Sua conta foi desconectada com sucesso.',
      icon: 'success',
      confirmButtonColor: '#1B8F5A'
    })
  } catch (error) {
    await Swal.fire({
      title: 'Não foi possível sair',
      text: 'Tente novamente em instantes.',
      icon: 'error',
      confirmButtonColor: '#1B8F5A'
    })
  }
}
</script>

<style scoped>
.wallet-app :deep(.v-application__wrap) {
  min-height: 100vh;
}

.gap-2 {
  gap: 8px;
}

.gap-4 {
  gap: 16px;
}
</style>
