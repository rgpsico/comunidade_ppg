<template>
  <footer class="site-footer">
    <div class="sf-inner">
      <div class="sf-marca">
        <div class="sf-nome display">{{ nome }}</div>
        <p class="sf-desc">Profissionais, lojas, eventos, vagas e projetos da comunidade em um só lugar.</p>
      </div>

      <nav class="sf-col" aria-label="Institucional">
        <div class="sf-titulo">Institucional</div>
        <button class="sf-link" @click="ui.goTo('sobre')">Sobre o portal</button>
        <button class="sf-link" @click="ui.goTo('cadastroPro')">Sou profissional: quero me cadastrar</button>
        <button class="sf-link" @click="ui.goTo('artigos')">Artigos</button>
      </nav>

      <div class="sf-col">
        <div class="sf-titulo">Contato</div>
        <a v-if="cfg.email_contato" class="sf-link" :href="`mailto:${cfg.email_contato}`">✉️ {{ cfg.email_contato }}</a>
        <a v-if="cfg.facebook_url" class="sf-link" :href="cfg.facebook_url" target="_blank" rel="noopener">📘 Facebook · Divulga PPG</a>
        <a v-if="cfg.instagram_url" class="sf-link" :href="cfg.instagram_url" target="_blank" rel="noopener">📷 Instagram</a>
      </div>
    </div>
    <div class="sf-base">© {{ ano }} {{ nome }} · versão beta</div>
  </footer>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { useUiStore } from '../../stores/ui'
import { useDataStore } from '../../stores/data'

const ui = useUiStore()
const data = useDataStore()
const cfg = computed(() => data.configuracao)
const nome = computed(() => cfg.value.nome_plataforma || 'Cria da Comunidade')
const ano = new Date().getFullYear()
</script>

<style scoped>
.site-footer { margin-top: 48px; border-top: 1px solid var(--line); background: var(--bg-2); }
.sf-inner { max-width: 1480px; padding: 32px; display: grid; grid-template-columns: 1.4fr 1fr 1fr; gap: 28px; }
.sf-nome { font-size: 20px; font-weight: 800; color: var(--cream); margin-bottom: 6px; }
.sf-desc { font-size: 13px; color: var(--muted); max-width: 340px; line-height: 1.5; margin: 0; }
.sf-col { display: flex; flex-direction: column; gap: 8px; align-items: flex-start; }
.sf-titulo { font-size: 11px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: var(--orange); margin-bottom: 2px; }
.sf-link { font-size: 13px; color: var(--cream); background: none; border: 0; padding: 0; cursor: pointer; text-decoration: none; text-align: left; font-family: inherit; }
.sf-link:hover { color: var(--orange); }
.sf-base { max-width: 1480px; padding: 14px 32px 20px; font-size: 12px; color: var(--muted-2, var(--muted)); border-top: 1px solid var(--line); }
@media (max-width: 768px) {
  .sf-inner { grid-template-columns: 1fr; padding: 24px 20px; gap: 20px; }
  .sf-base { padding: 12px 20px 18px; }
}
</style>
