<template>
  <section v-if="itens.length > 0" class="vitrine">
    <div class="vitrine-head">
      <div>
        <div class="vitrine-eyebrow">🤝 da comunidade pra você</div>
        <h3 class="vitrine-titulo display">Lojas e profissionais <span class="text-gradient-orange">aqui perto</span></h3>
      </div>
      <div class="vitrine-setas">
        <button class="seta" aria-label="Anterior" @click="rolar(-1)">‹</button>
        <button class="seta" aria-label="Próximo" @click="rolar(1)">›</button>
      </div>
    </div>

    <div ref="trilho" class="vitrine-trilho">
      <button
        v-for="item in itens"
        :key="item.tipo + item.id"
        class="vitrine-card"
        @click="abrir(item)"
      >
        <div class="vc-img" :style="{ background: `linear-gradient(135deg, ${item.c1}, ${item.c2})` }">
          <img v-if="item.imagem" :src="item.imagem" :alt="item.nome" loading="lazy" />
          <span v-else class="vc-iniciais">{{ item.iniciais }}</span>
          <span class="vc-tipo" :class="item.tipo">{{ item.tipo === 'loja' ? '🛍️ Loja' : '🛠️ Profissional' }}</span>
        </div>
        <div class="vc-info">
          <div class="vc-nome">{{ item.nome }}</div>
          <div class="vc-sub">{{ item.sub }}</div>
          <span class="vc-ver">{{ item.tipo === 'loja' ? 'Ver loja →' : 'Ver perfil →' }}</span>
        </div>
      </button>
    </div>

    <div class="vitrine-links">
      <button class="link-btn" @click="ui.goTo('lojas')">Todas as lojas →</button>
      <button class="link-btn" @click="ui.goTo('profissionais')">Todos os profissionais →</button>
    </div>
  </section>
</template>

<script setup lang="ts">
import { computed, ref } from 'vue'
import { useUiStore } from '../../stores/ui'
import { useDataStore } from '../../stores/data'
import type { Pro, Loja } from '../../types'

const ui = useUiStore()
const data = useDataStore()
const trilho = ref<HTMLElement | null>(null)

interface Item {
  tipo: 'loja' | 'pro'
  id: string
  nome: string
  sub: string
  imagem: string | null
  iniciais: string
  c1: string
  c2: string
  ref: Pro | Loja
}

function iniciaisDe(nome: string): string {
  return nome.split(/\s+/).filter(Boolean).slice(0, 2).map(p => p[0]).join('').toUpperCase()
}

// Intercala lojas e profissionais (verificadas/premium primeiro), até 12 cards
const itens = computed<Item[]>(() => {
  const lojas: Item[] = [...data.lojas]
    .sort((a, b) => Number(!!b.verificado) - Number(!!a.verificado))
    .map(l => ({
      tipo: 'loja', id: l.id, nome: l.nome, sub: l.categoria,
      imagem: l.capaUrl || l.logoUrl || null, iniciais: iniciaisDe(l.nome),
      c1: l.cor1 || '#FF5E1A', c2: l.cor2 || '#FFD23F', ref: l,
    }))
  const pros: Item[] = [...data.pros]
    .sort((a, b) => Number(!!b.isPremium) - Number(!!a.isPremium))
    .map(p => ({
      tipo: 'pro', id: p.id, nome: p.name, sub: p.role,
      imagem: p.photoUrl || null, iniciais: p.initials || iniciaisDe(p.name),
      c1: p.c1, c2: p.c2, ref: p,
    }))
  const out: Item[] = []
  for (let i = 0; i < Math.max(lojas.length, pros.length); i++) {
    if (lojas[i]) out.push(lojas[i])
    if (pros[i]) out.push(pros[i])
  }
  return out.slice(0, 12)
})

function abrir(item: Item) {
  if (item.tipo === 'loja') ui.openLoja(item.ref as Loja)
  else ui.openPro(item.ref as Pro)
}

function rolar(dir: number) {
  const el = trilho.value
  if (el) el.scrollBy({ left: dir * el.clientWidth * 0.8, behavior: 'smooth' })
}
</script>

<style scoped>
.vitrine { margin-top: 36px; padding-top: 28px; border-top: 1px solid var(--line, rgba(0,0,0,.08)); }
.vitrine-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 12px; margin-bottom: 14px; }
.vitrine-eyebrow { font-size: 11px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: var(--orange, #FF5E1A); margin-bottom: 4px; }
.vitrine-titulo { font-size: 22px; line-height: 1.15; margin: 0; }
.vitrine-setas { display: flex; gap: 6px; }
.seta { width: 34px; height: 34px; border-radius: 50%; border: 1px solid var(--line, rgba(0,0,0,.12)); background: var(--card, #fff); font-size: 20px; line-height: 1; cursor: pointer; color: inherit; }
.seta:hover { border-color: var(--orange, #FF5E1A); color: var(--orange, #FF5E1A); }

.vitrine-trilho { display: flex; gap: 12px; overflow-x: auto; scroll-snap-type: x mandatory; padding-bottom: 8px; scrollbar-width: thin; }
.vitrine-card { flex: 0 0 200px; scroll-snap-align: start; text-align: left; border-radius: 16px; overflow: hidden; border: 1px solid var(--line, rgba(0,0,0,.08)); background: var(--card, #fff); cursor: pointer; padding: 0; color: inherit; font: inherit; transition: transform .2s, box-shadow .2s; }
.vitrine-card:hover { transform: translateY(-3px); box-shadow: 0 8px 22px rgba(0,0,0,.08); }
.vc-img { position: relative; height: 120px; display: flex; align-items: center; justify-content: center; overflow: hidden; }
.vc-img img { width: 100%; height: 100%; object-fit: cover; }
.vc-iniciais { font-size: 40px; font-weight: 800; color: #fff; opacity: .95; }
.vc-tipo { position: absolute; top: 8px; left: 8px; font-size: 10px; font-weight: 700; padding: 3px 8px; border-radius: 999px; background: rgba(0,0,0,.6); color: #fff; }
.vc-info { padding: 10px 12px 12px; display: flex; flex-direction: column; gap: 3px; }
.vc-nome { font-weight: 700; font-size: 14px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.vc-sub { font-size: 12px; color: var(--muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.vc-ver { margin-top: 4px; font-size: 12px; font-weight: 700; color: var(--orange, #FF5E1A); }

.vitrine-links { display: flex; gap: 16px; flex-wrap: wrap; margin-top: 10px; }
.link-btn { font-size: 13px; font-weight: 600; color: var(--orange, #FF5E1A); cursor: pointer; background: none; border: 0; padding: 0; }

@media (max-width: 768px) {
  .vitrine-setas { display: none; }
  .vitrine-card { flex-basis: 64%; }
  .vitrine-titulo { font-size: 19px; }
}
</style>
