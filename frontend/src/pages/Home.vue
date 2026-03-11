<template>
  <v-container class="py-12">
    <v-row align="center" class="fade-up">
      <v-col cols="12" md="6">
        <span class="soft-pill">Carteira Financeira</span>
        <h1 class="hero-title text-h3 text-md-h2 mt-4">
          Controle seu saldo com fluidez e total segurança.
        </h1>
        <p class="text-subtitle-1 mt-4 text-medium-emphasis">
          Depósitos, transferências e reversões em um painel único, responsivo
          e pensado para decisões rápidas.
        </p>
        <div class="d-flex flex-wrap ga-3 mt-6">
          <v-btn color="primary" size="large" to="/register" prepend-icon="mdi-account-plus">
            Criar conta
          </v-btn>
          <v-btn variant="outlined" color="primary" size="large" to="/login" prepend-icon="mdi-login">
            Já tenho conta
          </v-btn>
        </div>
      </v-col>
      <v-col cols="12" md="6">
        <v-card class="glass-card pa-6">
          <div class="d-flex align-center justify-space-between mb-6">
            <div>
              <div class="text-overline text-medium-emphasis">Saldo Atual</div>
              <div class="text-h4 font-weight-bold">R$ 12.580,90</div>
            </div>
            <v-icon color="primary" size="36">mdi-cash</v-icon>
          </div>
          <v-divider />
          <v-list density="comfortable" class="mt-4">
            <v-list-item
              prepend-icon="mdi-plus-circle"
              title="Depósito instantâneo"
              subtitle="Saldo atualizado em tempo real"
            />
            <v-list-item
              prepend-icon="mdi-swap-horizontal"
              title="Transferência segura"
              subtitle="Validação de saldo antes do envio"
            />
            <v-list-item
              prepend-icon="mdi-undo"
              title="Reversões controladas"
              subtitle="Histórico completo e rastreável"
            />
          </v-list>
        </v-card>
      </v-col>
    </v-row>
  </v-container>
</template>

<script setup lang="ts"></script>
