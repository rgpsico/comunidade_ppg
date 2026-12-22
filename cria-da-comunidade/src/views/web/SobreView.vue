<template>
  <div class="sobre-page fade-up">
    <div class="eyebrow">ℹ️ sobre</div>
    <h1 class="page-title display">Sobre o portal <span class="text-gradient-orange">{{ nome }}</span></h1>

    <div class="sobre-corpo">
      <template v-if="cfg.sobre_texto">
        <p v-for="(par, i) in paragrafos" :key="i">{{ par }}</p>
      </template>
      <template v-else>
        <p>O <strong>{{ nome }}</strong> é um portal feito para a comunidade{{ lugar ? ` do ${lugar}` : '' }}: reúne em um só lugar os profissionais, as lojas, os eventos, as vagas, os projetos sociais e as notícias daqui.</p>
        <p>O portal é operado pela equipe da página <strong>Divulga PPG</strong>, que divulga o comércio, os serviços e o que acontece na comunidade. O cadastro de profissionais e lojas é gratuito.</p>
        <p>Este é um projeto em <strong>versão beta</strong>: algumas áreas ainda estão crescendo. Se encontrar algum erro ou quiser sugerir algo, fale com a gente.</p>
      </template>

      <h2 class="sobre-sub display">Fale com a gente</h2>
      <ul class="sobre-contatos">
        <li v-if="cfg.email_contato"><a :href="`mailto:${cfg.email_contato}`">✉️ {{ cfg.email_contato }}</a></li>
        <li v-if="cfg.facebook_url"><a :href="cfg.facebook_url" target="_blank" rel="noopener">📘 Página Divulga PPG no Facebook</a></li>
        <li v-if="cfg.instagram_url"><a :href="cfg.instagram_url" target="_blank" rel="noopener">📷 Instagram</a></li>
      </ul>

      <button class="cta" @click="ui.goTo('cadastroPro')">🛠️ Sou profissional: quero me cadastrar</button>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { useUiStore } from '../../stores/ui'
import { useDataStore } from '../../stores/data'

const ui = useUiStore()
const data = useDataStore()
const cfg = computed(() => data.configuracao)
const nome = computed(() => cfg.value.nome_plataforma || 'Cria da Comunidade')
const lugar = computed(() => data.activeComunidade?.nome ?? data.communities[0]?.nome ?? '')
const paragrafos = computed(() => (cfg.value.sobre_texto ?? '').split(/\n\s*\n|\n/).map(p => p.trim()).filter(Boolean))
</script>

<style scoped>
.sobre-page { padding: 28px 32px; max-width: 760px; }
.page-title { font-size: clamp(28px, 3.5vw, 44px); font-weight: 800; margin: 6px 0 18px; }
.sobre-corpo p { font-size: 15px; line-height: 1.7; color: var(--cream); margin: 0 0 14px; }
.sobre-sub { font-size: 20px; font-weight: 800; margin: 28px 0 10px; }
.sobre-contatos { list-style: none; padding: 0; margin: 0 0 24px; display: flex; flex-direction: column; gap: 8px; }
.sobre-contatos a { color: var(--orange); font-weight: 600; text-decoration: none; font-size: 14px; }
.cta { padding: 12px 18px; border-radius: 12px; border: 0; background: var(--orange); color: #fff; font-weight: 700; cursor: pointer; font-size: 14px; }
@media (max-width: 768px) { .sobre-page { padding: 20px; } }
</style>
