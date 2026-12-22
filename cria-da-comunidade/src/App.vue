<template>
  <!-- Assistente de cadastro de profissionais: tela cheia, sem menus (é um link para enviar a quem ainda não conhece o portal) -->
  <CadastroProView v-if="ui.activeView === 'cadastroPro'" />
  <!-- Cadastro e painel do mototaxista: também tela cheia, são links enviados por WhatsApp -->
  <MototaxiCadastroView v-else-if="ui.activeView === 'mototaxiCadastro'" />
  <MototaxiPainelView v-else-if="ui.activeView === 'mototaxiPainel'" />
  <template v-else>
  <div class="app">
    <AppSidebar />
    <div class="main-wrap">
      <AppTopbar />
      <main class="main-content">
        <Transition name="view" mode="out-in">
          <component :is="currentView" :key="ui.activeView" />
        </Transition>
        <AppFooter />
      </main>
    </div>
  </div>
  <BottomNav />
  </template>
</template>

<script setup lang="ts">
import { computed, onMounted, watch } from 'vue'
import { useUiStore } from './stores/ui'
import { useDataStore } from './stores/data'
import { useAuthStore } from './stores/auth'
import AppSidebar from './components/layout/AppSidebar.vue'
import AppTopbar from './components/layout/AppTopbar.vue'
import AppFooter from './components/layout/AppFooter.vue'
import SobreView from './views/web/SobreView.vue'
import type { WebView } from './types'
import HomeView from './views/web/HomeView.vue'
import ProsView from './views/web/ProsView.vue'
import EventosView from './views/web/EventosView.vue'
import ProjetosView from './views/web/ProjetosView.vue'
import VagasView from './views/web/VagasView.vue'
import ProDetail from './views/web/details/ProDetail.vue'
import EventDetail from './views/web/details/EventDetail.vue'
import ProjDetail from './views/web/details/ProjDetail.vue'
import VagaDetail from './views/web/details/VagaDetail.vue'
import LojasView from './views/web/LojasView.vue'
import LojaDetail from './views/web/details/LojaDetail.vue'
import ProdutoDetail from './views/web/details/ProdutoDetail.vue'
import ArtigosView from './views/web/ArtigosView.vue'
import ArtigoDetail from './views/web/details/ArtigoDetail.vue'
import InformativosView from './views/web/InformativosView.vue'
import InformativoDetail from './views/web/details/InformativoDetail.vue'
import LoginView from './views/web/LoginView.vue'
import ProfileView from './views/web/ProfileView.vue'
import CurriculoView from './views/web/CurriculoView.vue'
import ChamadosView from './views/web/ChamadosView.vue'
import ChamadoDetail from './views/web/details/ChamadoDetail.vue'
import FutebolView from './views/web/FutebolView.vue'
import PeladaDetail from './views/web/details/PeladaDetail.vue'
import CadastroProView from './views/web/CadastroProView.vue'
import MototaxisView from './views/web/MototaxisView.vue'
import MototaxiCadastroView from './views/web/MototaxiCadastroView.vue'
import MototaxiPainelView from './views/web/MototaxiPainelView.vue'
import BottomNav from './components/layout/BottomNav.vue'

const ui = useUiStore()
const data = useDataStore()
const auth = useAuthStore()

const views = {
  inicio: HomeView,
  sobre: SobreView,
  profissionais: ProsView,
  eventos: EventosView,
  projetos: ProjetosView,
  vagas: VagasView,
  proDetail: ProDetail,
  eventDetail: EventDetail,
  projDetail: ProjDetail,
  vagaDetail: VagaDetail,
  lojas: LojasView,
  lojaDetail: LojaDetail,
  produtoDetail: ProdutoDetail,
  artigos: ArtigosView,
  artigoDetail: ArtigoDetail,
  informativos: InformativosView,
  informativoDetail: InformativoDetail,
  login: LoginView,
  perfil: ProfileView,
  curriculos: CurriculoView,
  chamados: ChamadosView,
  chamadoDetail: ChamadoDetail,
  futebol: FutebolView,
  peladaDetail: PeladaDetail,
  cadastroPro: CadastroProView,
  mototaxis: MototaxisView,
  mototaxiCadastro: MototaxiCadastroView,
  mototaxiPainel: MototaxiPainelView,
}

const currentView = computed(() => views[ui.activeView])

// /mototaxi, /mototaxi/cadastro e /mototaxi/painel/{token} (com ou sem slug da comunidade).
// Precisa vir antes do /cadastro: "/mototaxi/cadastro" também casaria como "/{slug}/cadastro".
function mototaxiViewFor(path: string): 'mototaxis' | 'mototaxiCadastro' | 'mototaxiPainel' | null {
  const m = path.match(/^(?:\/[a-z0-9_-]+)?\/mototaxi(?:\/(cadastro)|\/(painel)\/[A-Za-z0-9]+)?\/?$/)
  if (!m) return null
  return m[1] ? 'mototaxiCadastro' : m[2] ? 'mototaxiPainel' : 'mototaxis'
}

// Páginas de lista: /profissionais, /vagas, /artigos... (com ou sem o slug da comunidade na frente).
// Sem isso, abrir o link direto (ou compartilhado) caía na página inicial.
const LISTAS: Record<string, WebView> = {
  profissionais: 'profissionais', eventos: 'eventos', vagas: 'vagas', lojas: 'lojas',
  projetos: 'projetos', artigos: 'artigos', informativos: 'informativos', chamados: 'chamados',
  curriculos: 'curriculos', futebol: 'futebol', sobre: 'sobre', inicio: 'inicio', login: 'login',
}
function listaViewFor(path: string): WebView | null {
  const m = path.match(/^(?:\/[a-z0-9_-]+)?\/([a-z]+)\/?$/)
  if (!m) return null
  const v = LISTAS[m[1]]
  if (!v) return null
  // "/{slug}" sozinho (ex.: /pavao) não é lista: só vale se o 1º segmento não for a própria lista
  return v
}

function resolveDeepLink() {
  const path   = window.location.pathname
  const params = new URLSearchParams(window.location.search)

  const mototaxi = mototaxiViewFor(path)
  if (mototaxi) {
    ui.activeView = mototaxi
    return
  }

  // Cadastro rápido de profissionais: /cadastro ou /{slug}/cadastro
  if (path.match(/^(?:\/[a-z0-9_-]+)?\/cadastro\/?$/)) {
    ui.activeView = 'cadastroPro'
    return
  }

  // Currículos
  if (path.match(/^\/curriculos/) || path.match(/^\/[a-z0-9_-]+\/curriculos/)) {
    ui.activeView = 'curriculos'
    return
  }

  // Futebol: /futebol, /futebol/{id} (com ou sem slug de comunidade)
  const peladaMatch = path.match(/^(?:\/[a-z0-9_-]+)?\/futebol\/(\d+)/)
  if (peladaMatch) {
    ui.openPelada(Number(peladaMatch[1]))
    return
  }
  if (path.match(/^\/futebol\/?$/) || path.match(/^\/[a-z0-9_-]+\/futebol\/?$/)) {
    ui.activeView = 'futebol'
    return
  }

  // Artigo por slug: /{slug}/artigos/{artigo-slug}
  const artigoSlugPath = path.match(/^\/[a-z0-9_-]+\/artigos\/([a-z0-9_-]+)$/)
  if (artigoSlugPath) {
    const a = data.artigos.find(a => a.slug === artigoSlugPath[1])
    if (a) { ui.openArtigo(a); return }
  }
  const artigoBarePath = path.match(/^\/artigos\/([a-z0-9_-]+)$/)
  if (artigoBarePath) {
    const a = data.artigos.find(a => a.slug === artigoBarePath[1])
    if (a) { ui.openArtigo(a); return }
  }

  // Slug-prefixed paths: /{slug}/module/{id} or /{slug}/module/{id}-{name-slug}
  const sluggedDetail = path.match(/^\/[a-z0-9_-]+\/(profissionais|eventos|vagas|lojas|projetos)\/(\d+)/)
  if (sluggedDetail) {
    const [, module, id] = sluggedDetail
    if (module === 'profissionais') {
      const p = data.pros.find(p => p.id === id)
      if (p) { ui.openPro(p); return }
    } else if (module === 'eventos') {
      const ev = data.events.find(e => e.id === id)
      if (ev) { ui.openEvent(ev); return }
    } else if (module === 'vagas') {
      const v = data.vagas.find(v => v.id === id)
      if (v) { ui.openVaga(v); return }
    } else if (module === 'lojas') {
      const l = data.lojas.find(l => l.id === id)
      if (l) { ui.openLoja(l); return }
    } else if (module === 'projetos') {
      const p = data.projects.find(p => p.id === id)
      if (p) { ui.openProj(p); return }
    }
  }

  // Bare path-based: /profissionais/3, /eventos/3, /vagas/3, /lojas/3, /projetos/3 (with optional slug suffix)
  const profissionalPath = path.match(/^\/profissionais\/(\d+)/)
  if (profissionalPath) {
    const p = data.pros.find(p => p.id === profissionalPath[1])
    if (p) { ui.openPro(p); return }
  }

  const eventoPath = path.match(/^\/eventos\/(\d+)/)
  if (eventoPath) {
    const ev = data.events.find(e => e.id === eventoPath[1])
    if (ev) { ui.openEvent(ev); return }
  }
  const vagaPath = path.match(/^\/vagas\/(\d+)/)
  if (vagaPath) {
    const v = data.vagas.find(v => v.id === vagaPath[1])
    if (v) { ui.openVaga(v); return }
  }
  // Produto detail: /lojas/:lojaId/produtos/:produtoId (com ou sem slug de comunidade)
  const produtoPathBare    = path.match(/^\/lojas\/(\d+)\/produtos\/(\d+)/)
  const produtoPathSlugged = path.match(/^\/[a-z0-9_-]+\/lojas\/(\d+)\/produtos\/(\d+)/)
  const produtoMatch       = produtoPathBare ?? produtoPathSlugged
  if (produtoMatch) {
    const lojaId    = produtoPathBare ? produtoPathBare[1] : produtoPathSlugged![1]
    const produtoId = produtoPathBare ? produtoPathBare[2] : produtoPathSlugged![2]
    ;(async () => {
      let loja = data.lojas.find(l => l.id === lojaId) ?? null
      if (!loja) loja = await data.fetchLojaDetail(lojaId)
      else if (!loja.produtos?.length) loja = await data.fetchLojaDetail(lojaId) ?? loja
      if (!loja) return
      const produto = loja.produtos?.find(p => p.id === produtoId)
      if (produto) ui.openProduto(produto, loja)
      else ui.openLoja(loja)
    })()
    return
  }

  const lojaPath = path.match(/^\/lojas\/(\d+)/)
  if (lojaPath) {
    const l = data.lojas.find(l => l.id === lojaPath[1])
    if (l) { ui.openLoja(l); return }
  }

  const projetoPath = path.match(/^\/projetos\/(\d+)/)
  if (projetoPath) {
    const p = data.projects.find(p => p.id === projetoPath[1])
    if (p) { ui.openProj(p); return }
  }

  // Query params legados: ?vaga=ID, ?loja=ID, ?evento=ID
  const vagaId = params.get('vaga')
  if (vagaId) {
    const v = data.vagas.find(v => v.id === vagaId)
    if (v) { ui.openVaga(v); return }
  }
  const lojaId = params.get('loja')
  if (lojaId) {
    const l = data.lojas.find(l => l.id === lojaId)
    if (l) { ui.openLoja(l); return }
  }
  const eventoId = params.get('evento')
  if (eventoId) {
    const ev = data.events.find(e => e.id === eventoId)
    if (ev) { ui.openEvent(ev); return }
  }

  // Lista (ou detalhe que não existe mais): abre a página da lista certa, não a inicial
  const lista = listaViewFor(path) ?? listaViewFor(path.replace(/\/[^/]+\/?$/, ''))
  if (lista) ui.activeView = lista
}

// Aplica variáveis CSS da configuração visual dinamicamente
watch(
  () => data.configuracao,
  (cfg) => {
    const root = document.documentElement
    root.style.setProperty('--orange',   cfg.cor_primaria)
    root.style.setProperty('--yellow',   cfg.cor_secundaria)
    root.style.setProperty('--green',    cfg.cor_destaque)
    root.style.setProperty('--bg',       cfg.cor_fundo)
    root.style.setProperty('--card',     cfg.cor_card)
    root.style.setProperty('--cream',    cfg.cor_texto)
    root.style.setProperty('--muted',    cfg.cor_muted)
    if (cfg.nome_plataforma) document.title = cfg.nome_plataforma
  },
  { deep: true }
)

onMounted(async () => {
  // O link do cadastro abre na hora, sem esperar o carregamento do resto do portal.
  const mototaxiRapido = mototaxiViewFor(window.location.pathname)
  if (mototaxiRapido && mototaxiRapido !== 'mototaxis') ui.activeView = mototaxiRapido
  else if (/^(?:\/[a-z0-9_-]+)?\/cadastro\/?$/.test(window.location.pathname)) ui.activeView = 'cadastroPro'
  else {
    // Enquanto os dados carregam, já mostra a página certa (a lista; o detalhe abre quando os dados chegam)
    const pth = window.location.pathname
    const l = listaViewFor(pth) ?? listaViewFor(pth.replace(/\/[^/]+\/?$/, ''))
    if (l) ui.activeView = l
  }

  // Carrega comunidades e usuário em paralelo
  await Promise.all([data.fetchComunidades(), auth.fetchMe()])

  // Resolve comunidade a partir do slug na URL (antes do fetchAll para filtrar corretamente)
  const urlPath = window.location.pathname
  const urlSlugMatch = urlPath.match(/^\/([a-z0-9_-]+)\//)
  if (urlSlugMatch) {
    const urlCommunity = data.communities.find(c => c.slug === urlSlugMatch[1])
    if (urlCommunity) {
      data.activeComunidadeId = urlCommunity.id
    } else if (auth.user?.comunidade_id) {
      data.activeComunidadeId = auth.user.comunidade_id
    }
  } else if (auth.user?.comunidade_id) {
    data.activeComunidadeId = auth.user.comunidade_id
  }

  await data.fetchAll()

  resolveDeepLink()

  // Botão Voltar do browser restaura a view correta
  window.addEventListener('popstate', () => {
    let p = window.location.pathname
    // Strip community slug prefix if recognized
    const slugMatch = p.match(/^\/([a-z0-9_-]+)(\/.+)$/)
    if (slugMatch && data.communities.some(c => c.slug === slugMatch[1])) {
      p = slugMatch[2]
    }
    const mototaxiPop = mototaxiViewFor(p)
    if (mototaxiPop) ui.activeView = mototaxiPop
    else if (p === '/' || p === '/inicio') ui.activeView = 'inicio'
    else if (p.startsWith('/eventos') && !p.match(/\/\d+/)) ui.activeView = 'eventos'
    else if (p.startsWith('/vagas') && !p.match(/\/\d+/)) ui.activeView = 'vagas'
    else if (p.startsWith('/lojas') && !p.match(/\/\d+/)) ui.activeView = 'lojas'
    else if (p.startsWith('/profissionais') && !p.match(/\/\d+/)) ui.activeView = 'profissionais'
    else if (p.startsWith('/projetos') && !p.match(/\/\d+/)) ui.activeView = 'projetos'
    else if (p.startsWith('/artigos') && !p.match(/\/[a-z0-9_-]+/)) ui.activeView = 'artigos'
    else if (p.startsWith('/curriculos')) ui.activeView = 'curriculos'
    else if (p.startsWith('/sobre')) ui.activeView = 'sobre'
    else if (p.match(/^\/futebol\/(\d+)/)) {
      ui.selectedPeladaId = Number(p.match(/^\/futebol\/(\d+)/)![1])
      ui.activeView = 'peladaDetail'
    }
    else if (p.startsWith('/futebol')) ui.activeView = 'futebol'
    else if (p.startsWith('/cadastro')) ui.activeView = 'cadastroPro'
  })
})
</script>

<style>
.app {
  display: grid;
  grid-template-columns: var(--sb-w) 1fr;
  min-height: 100vh;
}

.main-wrap {
  display: flex;
  flex-direction: column;
  min-height: 100vh;
  overflow: hidden;
}

.main-content {
  flex: 1;
  overflow-y: auto;
}

@media (max-width: 768px) {
  .app {
    grid-template-columns: 1fr;
  }
  .main-content {
    padding-bottom: var(--bn-h);
  }
}

/* View transitions */
.view-enter-active,
.view-leave-active {
  transition: opacity 0.25s ease, transform 0.25s ease;
}
.view-enter-from {
  opacity: 0;
  transform: translateY(8px);
}
.view-leave-to {
  opacity: 0;
  transform: translateY(-4px);
}
</style>
