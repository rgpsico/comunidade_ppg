<template>
  <div class="home fade-up">
    <!-- Hero -->
    <section class="hero">
      <div class="sky" aria-hidden="true">
        <div class="sun"></div>
        <div class="cloud c1"></div>
        <div class="cloud c2"></div>
        <div class="kite k1"><span></span></div>
        <div class="kite k2"><span></span></div>
        <div class="morro">
          <div v-for="h in skylineHouses" :key="h.id" class="house" :style="h.style">
            <i class="roof" :style="{ background: h.roof }"></i>
            <div v-for="w in h.windows" :key="w" class="window" :class="{ dark: w % 3 === 1 }"></div>
          </div>
        </div>
      </div>
      <div class="hero-content">
        <div class="hero-tag">
          <span class="tag-dot"></span>
          feito pela comunidade
        </div>
        <h1 class="hero-title display">
          Tudo que acontece na <span class="text-gradient-orange">comunidade</span> em um só lugar.
        </h1>
        <p class="hero-sub">Profissionais, eventos, projetos sociais e oportunidades — do morro pro mundo.</p>
        <div class="hero-search">
          <svg width="16" height="16" fill="none" stroke="var(--muted)" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
          </svg>
          <input type="text" placeholder="Qual serviço você procura?" />
          <button class="hero-search-btn">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
              <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
            </svg>
          </button>
        </div>
      </div>
      <div v-if="heroStats.length" class="hero-stats">
        <div v-for="st in heroStats" :key="st.l" class="hstat">
          <span class="hstat-n">{{ st.n }}</span>
          <span class="hstat-l">{{ st.l }}</span>
        </div>
      </div>
    </section>

    <!-- Quick actions -->
    <section class="section">
      <div class="quick-grid">
        <button v-for="action in quickActions" :key="action.label" class="qa-btn">
          <div class="qa-icon" :style="{ background: action.color + '2E' }">{{ action.icon }}</div>
          <span class="qa-label">{{ action.label }}</span>
          <span class="qa-count">{{ data.loading ? '...' : (action.count ? action.count + (action.count === 1 ? ' profissional' : ' profissionais') : 'Seja o primeiro') }}</span>
        </button>
      </div>
    </section>

    <!-- Patrocinador Master -->
    <PatrocinadorBanner />

    <!-- Profissionais Premium -->
    <section class="section">
      <div class="section-head">
        <div>
          <div class="eyebrow">🤝 da comunidade</div>
          <h2 class="section-title display">Profissionais <span class="text-gradient-orange">em destaque</span></h2>
        </div>
        <div class="section-actions">
          <div class="tabs-row">
            <button
              v-for="cat in proCategories"
              :key="cat"
              class="tab-btn"
              :class="{ active: activeCat === cat }"
              @click="activeCat = cat"
            >{{ cat }}</button>
          </div>
          <button class="link-btn" @click="ui.goTo('profissionais')">Ver todos →</button>
        </div>
      </div>
      <div v-if="data.falhou('pros')" class="premium-empty"><p>Não foi possível carregar os profissionais agora.</p><button class="link-btn" @click="data.fetchAll()">Tentar de novo →</button></div>
      <div v-else-if="!data.pronto('pros')" class="sk-grid"><div v-for="i in 4" :key="i" class="sk-card"></div></div>
      <div v-else-if="filteredPros.length > 0" class="pros-grid">
        <ProCard
          v-for="pro in filteredPros.slice(0, 4)"
          :key="pro.id"
          :pro="pro"
          @click="ui.openPro(pro)"
        />
      </div>
      <div v-else-if="data.pronto('pros')" class="premium-empty">
        <div class="pe-icon">👑</div>
        <p>Nenhum profissional nesta categoria ainda.</p>
        <button class="link-btn" @click="ui.goTo('profissionais')">Ver todos os profissionais →</button>
      </div>
    </section>

    <!-- Lojas da comunidade -->
    <section v-if="lojasHome.length > 0" class="section">
      <div class="section-head">
        <div>
          <div class="eyebrow">🛍️ compre perto de casa</div>
          <h2 class="section-title display">Lojas <span class="text-gradient-orange">da comunidade</span></h2>
        </div>
        <button class="link-btn" @click="ui.goTo('lojas')">Ver todas →</button>
      </div>
      <div class="lojas-home-grid">
        <LojaCard
          v-for="loja in lojasHome"
          :key="loja.id"
          :loja="loja"
          @click="ui.openLoja(loja)"
        />
      </div>
    </section>

    <!-- Eventos (só aparece se houver evento) -->
    <section v-if="!data.falhou('events') && (!data.pronto('events') || data.events.length > 0)" class="section">
      <div class="section-head">
        <div>
          <div class="eyebrow">🎉 rola na comunidade</div>
          <h2 class="section-title display">Eventos</h2>
        </div>
        <button class="link-btn" @click="ui.goTo('eventos')">Ver todos →</button>
      </div>
      <div v-if="data.events.length > 0" class="events-grid">
        <EventCard
          :event="data.events[0]"
          :featured="true"
          @click="ui.openEvent(data.events[0])"
        />
        <div class="events-col">
          <EventCard
            v-for="ev in data.events.slice(1, 3)"
            :key="ev.id"
            :event="ev"
            @click="ui.openEvent(ev)"
          />
        </div>
      </div>
      <div v-else class="sk-grid"><div v-for="i in 3" :key="i" class="sk-card"></div></div>
    </section>

    <!-- Projetos sociais (só aparece se houver projeto) -->
    <section v-if="!data.falhou('projects') && (!data.pronto('projects') || data.projects.length > 0)" class="section">
      <div class="section-head">
        <div>
          <div class="eyebrow">❤ projetos sociais</div>
          <h2 class="section-title display">Projetos que <span class="text-gradient-green">mudam</span> a comunidade</h2>
        </div>
        <button class="link-btn" @click="ui.goTo('projetos')">Ver todos →</button>
      </div>
      <div v-if="data.projects.length > 0" class="projs-grid">
        <ProjectCard
          v-for="proj in data.projects.slice(0, 3)"
          :key="proj.id"
          :proj="proj"
          @click="ui.openProj(proj)"
        />
      </div>
      <div v-else class="sk-grid"><div v-for="i in 3" :key="i" class="sk-card"></div></div>
    </section>

    <!-- Heróis da Comunidade (Ranking de Chamados) -->
    <section v-if="data.ranking.length > 0" class="section">
      <div class="section-head">
        <div>
          <div class="eyebrow">🏆 quem ajuda mais</div>
          <h2 class="section-title display">Heróis da <span class="text-gradient-green">Comunidade</span></h2>
        </div>
        <button class="link-btn" @click="ui.goTo('chamados')">Ver chamados →</button>
      </div>
      <div class="ranking-scroll">
        <div
          v-for="(hero, i) in data.ranking.slice(0, 5)"
          :key="hero.user_id"
          class="ranking-card"
        >
          <div class="rank-pos" :class="{ gold: i === 0, silver: i === 1, bronze: i === 2 }">
            {{ i === 0 ? '🥇' : i === 1 ? '🥈' : i === 2 ? '🥉' : `#${i + 1}` }}
          </div>
          <div class="rank-avatar">{{ hero.name.split(' ').map((w: string) => w[0]).slice(0, 2).join('').toUpperCase() }}</div>
          <div class="rank-info">
            <div class="rank-name">{{ hero.name }}</div>
            <div class="rank-pts">{{ hero.pontos }} pts</div>
            <div class="rank-desc">
              <span v-if="hero.chamados_ajudados > 0">{{ hero.chamados_ajudados }} chamados</span>
              <span v-if="hero.total_doado > 0">R$ {{ hero.total_doado.toLocaleString('pt-BR') }} doados</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Chamados em aberto preview -->
    <section v-if="chamadosAbertos.length > 0" class="section">
      <div class="section-head">
        <div>
          <div class="eyebrow">🔧 precisa de ajuda</div>
          <h2 class="section-title display">Chamados <span class="text-gradient-orange">em aberto</span></h2>
        </div>
        <button class="link-btn" @click="ui.goTo('chamados')">Ver todos →</button>
      </div>
      <div class="chamados-preview">
        <div
          v-for="c in chamadosAbertos.slice(0, 3)"
          :key="c.id"
          class="chamado-pill"
          @click="ui.openChamado(c)"
        >
          <span class="pill-urgencia" :class="c.urgencia">{{ c.urgencia === 'critico' ? '🚨' : c.urgencia === 'urgente' ? '⚡' : '📋' }}</span>
          <span class="pill-titulo">{{ c.titulo }}</span>
          <span class="pill-cat">{{ c.categoria }}</span>
        </div>
      </div>
    </section>

    <!-- Vagas + Feed -->
    <section v-if="mostraVagas || mostraFeed" class="section two-col-section" :class="{ 'uma-coluna': !(mostraVagas && mostraFeed) }">
      <div v-if="mostraVagas" class="vagas-col">
        <div class="section-head">
          <div>
            <div class="eyebrow">💼 vagas</div>
            <h2 class="section-title display">Oportunidades</h2>
          </div>
          <button class="link-btn" @click="ui.goTo('vagas')">Ver todas →</button>
        </div>
        <div v-if="!data.pronto('vagas')" class="sk-grid"><div v-for="i in 3" :key="i" class="sk-card baixo"></div></div>
        <div v-else class="vagas-list">
          <VagaCard
            v-for="vaga in data.vagas.slice(0, 3)"
            :key="vaga.id"
            :vaga="vaga"
            @click="ui.openVaga(vaga)"
          />
        </div>
      </div>
      <div v-if="mostraFeed" class="feed-col">
        <div class="section-head">
          <div>
            <div class="eyebrow">📸 feed</div>
            <h2 class="section-title display">Da quebrada</h2>
          </div>
        </div>
        <div v-if="!data.pronto('feed')" class="sk-grid"><div v-for="i in 4" :key="i" class="sk-card baixo"></div></div>
        <div class="feed-grid" v-else>
          <div
            v-for="item in data.feedPosts" :key="item.id"
            class="feed-item" :class="item.tamanho === 'normal' ? '' : item.tamanho"
            :style="item.imagem_url
              ? { backgroundImage: `url(${item.imagem_url})`, backgroundSize: 'cover', backgroundPosition: 'center' }
              : { background: `linear-gradient(135deg, ${item.cor1}, ${item.cor2})` }">
            <div class="feed-overlay"></div>
            <div class="feed-info">
              <div class="feed-author">{{ item.autor }}</div>
              <div class="feed-time" v-if="item.legenda">{{ item.legenda }}</div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import { useUiStore } from '../../stores/ui'
import { useDataStore } from '../../stores/data'
import PatrocinadorBanner from '../../components/ui/PatrocinadorBanner.vue'
import ProCard from '../../components/ui/ProCard.vue'
import LojaCard from '../../components/ui/LojaCard.vue'
import EventCard from '../../components/ui/EventCard.vue'
import ProjectCard from '../../components/ui/ProjectCard.vue'
import VagaCard from '../../components/ui/VagaCard.vue'

const ui = useUiStore()
const data = useDataStore()

const activeCat = ref('Todos')
const proCategories = ['Todos', 'Beleza', 'Construção', 'Casa', 'Transporte']

// Home: premium primeiro; quando não houver premium suficiente, os demais completam a área (a home nunca fica vazia)
const premiumPros = computed(() => [
  ...data.pros.filter(p => p.isPremium),
  ...data.pros.filter(p => !p.isPremium),
])

// Números do topo: vêm do banco (/estatisticas). Número 0 não aparece.
const heroStats = computed(() => {
  const e = data.estatisticas
  if (!e) return []
  return [
    { n: e.profissionais, l: e.profissionais === 1 ? 'profissional' : 'profissionais' },
    { n: e.lojas, l: e.lojas === 1 ? 'loja' : 'lojas' },
    { n: e.eventos, l: e.eventos === 1 ? 'evento' : 'eventos' },
    { n: e.projetos, l: e.projetos === 1 ? 'projeto ativo' : 'projetos ativos' },
  ].filter(x => x.n > 0)
})

// Vagas e feed: enquanto carrega mostra o skeleton; depois só aparecem se tiverem conteúdo
const mostraVagas = computed(() => data.falhou('vagas') ? false : !data.pronto('vagas') || data.vagas.length > 0)
const mostraFeed = computed(() => data.falhou('feed') ? false : !data.pronto('feed') || data.feedPosts.length > 0)

// Lojas na home: verificadas primeiro, até 4
const lojasHome = computed(() =>
  [...data.lojas].sort((a, b) => Number(!!b.verificado) - Number(!!a.verificado)).slice(0, 4)
)

// Chamados em aberto
const chamadosAbertos = computed(() => data.chamados.filter(c => c.status === 'aberto'))

const filteredPros = computed(() =>
  activeCat.value === 'Todos'
    ? premiumPros.value
    : premiumPros.value.filter(p => p.category === activeCat.value)
)

const quickActions = computed(() => {
  const defs = [
    { icon: '⚡', label: 'Eletricista', color: '#FFD23F' },
    { icon: '🧹', label: 'Diarista',    color: '#2BD96B' },
    { icon: '✂️', label: 'Barbeiro',    color: '#FF5E1A' },
    { icon: '🏍️', label: 'Mototáxi',   color: '#FFD23F' },
    { icon: '💪', label: 'Personal',    color: '#2BD96B' },
    { icon: '💅', label: 'Manicure',    color: '#FF5E1A' },
    { icon: '🔨', label: 'Pedreiro',    color: '#FFD23F' },
    { icon: '🎨', label: 'Designer',    color: '#2BD96B' },
  ]
  return defs.map(a => ({
    ...a,
    count: data.pros.filter(p =>
      p.role.toLowerCase().includes(a.label.toLowerCase()) ||
      (p.tags ?? []).some(t => t.toLowerCase().includes(a.label.toLowerCase()))
    ).length,
  }))
})


// Morro colorido do topo: casinhas empilhadas na encosta (valores fixos para não "pular" a cada render)
const CORES_CASAS = ['#FF7A45', '#FFC83D', '#2BB3F0', '#FF4F8B', '#1FBF5B', '#7C5CFF', '#FF9F1C', '#38D1C5', '#F25C54']
const TELHADOS = ['#C2410C', '#B45309', '#0E7490', '#BE185D', '#15803D', '#5B21B6']
function rnd(n: number) { const x = Math.sin(n * 99.13) * 43758.5453; return x - Math.floor(x) }
const skylineHouses = Array.from({ length: 34 }, (_, i) => {
  const col = i % 17
  const fila = Math.floor(i / 17)
  const x = 44 + col * 3.4 + rnd(i) * 1.2            // % da largura
  const encosta = Math.sin(((x - 44) / 60) * Math.PI) // 0 nas pontas, 1 no topo do morro
  const w = 34 + rnd(i + 7) * 26
  const h = 30 + rnd(i + 3) * 22
  const bottom = fila === 0 ? encosta * 70 : encosta * 70 + 30 + rnd(i + 11) * 10
  return {
    id: i,
    roof: TELHADOS[i % TELHADOS.length],
    style: {
      left: `${x}%`,
      width: `${w}px`,
      height: `${h}px`,
      bottom: `${bottom}px`,
      background: CORES_CASAS[(i * 5) % CORES_CASAS.length],
      zIndex: String(fila === 0 ? 3 : 2),
    },
    windows: Array.from({ length: 2 + Math.floor(rnd(i + 5) * 3) }, (_, j) => j),
  }
})
</script>

<style scoped>
.home { padding: 28px 32px; max-width: 1480px; }

/* Hero */
.hero {
  height: 380px;
  border-radius: var(--radius-2xl);
  overflow: hidden;
  position: relative;
  margin-bottom: 28px;
  background: linear-gradient(180deg, #9FDCFF 0%, #CDEEFF 45%, #FFF1D6 100%);
  box-shadow: var(--shadow-hero);
  isolation: isolate;
}
.sky { position: absolute; inset: 0; overflow: hidden; }
.sun {
  position: absolute; top: 34px; right: 9%;
  width: 92px; height: 92px; border-radius: 50%;
  background: radial-gradient(circle at 38% 38%, #FFF6B8, #FFC83D 55%, #FF9F1C);
  box-shadow: 0 0 0 14px rgba(255,200,61,0.18), 0 0 60px 20px rgba(255,190,60,0.45);
  animation: sol 7s ease-in-out infinite;
}
@keyframes sol { 50% { transform: scale(1.05); } }
.cloud {
  position: absolute; height: 26px; border-radius: 999px; background: #fff; opacity: 0.9;
  animation: nuvem 60s linear infinite;
}
.cloud::before, .cloud::after { content: ''; position: absolute; background: #fff; border-radius: 50%; }
.cloud::before { width: 34px; height: 34px; left: 16%; top: -16px; }
.cloud::after  { width: 26px; height: 26px; left: 50%; top: -10px; }
.c1 { width: 96px; top: 46px; left: -120px; }
.c2 { width: 70px; top: 104px; left: -120px; animation-duration: 85s; animation-delay: -42s; opacity: 0.75; }
@keyframes nuvem { to { transform: translateX(1600px); } }
.kite {
  position: absolute; width: 30px; height: 30px; transform: rotate(45deg);
  border-radius: 4px; animation: pipa 5s ease-in-out infinite;
}
.kite span {
  position: absolute; left: 100%; top: 100%; width: 2px; height: 120px;
  background: linear-gradient(rgba(42,28,18,0.35), transparent);
  transform: rotate(-45deg); transform-origin: top left;
}
.k1 { top: 40px; right: 30%; background: linear-gradient(135deg, #FF4F8B 50%, #FFC83D 50%); }
.k2 { top: 96px; right: 22%; width: 22px; height: 22px; background: linear-gradient(135deg, #2BB3F0 50%, #1FBF5B 50%); animation-delay: -2s; }
@keyframes pipa { 50% { transform: rotate(52deg) translate(-6px, 6px); } }
.morro {
  position: absolute; left: 0; right: 0; bottom: 0; height: 100%;
}
.morro::before {
  content: ''; position: absolute; left: 38%; right: -6%; bottom: -40px; height: 170px;
  background: #7BC67B; border-radius: 50% 50% 0 0 / 100% 100% 0 0; z-index: 1;
}
.house {
  position: absolute;
  border-radius: 3px 3px 0 0;
  display: flex; flex-wrap: wrap; align-content: center; justify-content: center;
  gap: 4px; padding: 6px;
  box-shadow: inset 0 -6px 0 rgba(0,0,0,0.08);
}
.roof { position: absolute; left: -2px; right: -2px; top: -4px; height: 5px; border-radius: 2px; }
.window { width: 7px; height: 8px; background: rgba(255,255,255,0.85); border-radius: 2px; }
.window.dark { background: rgba(42,28,18,0.35); }
.hero-overlay {
  position: absolute; inset: 0; z-index: 4; pointer-events: none;
  background: linear-gradient(90deg, rgba(255,248,240,0.92) 0%, rgba(255,248,240,0.7) 38%, rgba(255,248,240,0) 62%);
}
.hero-content {
  position: absolute;
  top: 50%; transform: translateY(-50%); left: 44px;
  max-width: 560px;
  z-index: 5;
}
.hero-tag {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 6px 14px;
  background: #fff;
  border-radius: 999px;
  font-size: 12px;
  font-weight: 700;
  color: var(--orange-deep);
  margin-bottom: 16px;
  box-shadow: 0 6px 16px -6px rgba(255,94,26,0.45);
}
.tag-dot {
  width: 8px; height: 8px;
  background: var(--green);
  border-radius: 50%;
  animation: pulse-dot 1.6s ease-out infinite;
  color: var(--green);
}
.hero-title {
  font-size: clamp(30px, 3.6vw, 52px);
  font-weight: 800;
  color: var(--cream);
  margin-bottom: 12px;
  line-height: 1.04;
  letter-spacing: -0.03em;
}
.hero-sub { font-size: 16px; color: #5B4A3C; margin-bottom: 22px; max-width: 40ch; }
.hero-search {
  display: flex;
  align-items: center;
  gap: 10px;
  max-width: 480px;
  padding: 0 8px 0 16px;
  height: 54px;
  background: #fff;
  border: 2px solid transparent;
  border-radius: 999px;
  box-shadow: 0 12px 30px -12px rgba(92,55,25,0.35);
  transition: border-color 0.2s, box-shadow 0.2s;
}
.hero-search:focus-within { border-color: var(--orange); box-shadow: 0 0 0 5px rgba(255,94,26,0.15); }
.hero-search input {
  flex: 1; background: none; border: none; outline: none;
  color: var(--cream); font-size: 15px;
}
.hero-search input::placeholder { color: var(--muted); }
.hero-search-btn {
  width: 40px; height: 40px;
  background: linear-gradient(135deg, var(--orange), #FF8A3D);
  border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  color: white;
  flex-shrink: 0;
}
.hero-stats {
  position: absolute;
  top: 20px; left: 44px;
  display: none;
}
.hstat { display: flex; flex-direction: column; align-items: flex-end; }
.hstat-n { font-family: var(--display); font-weight: 800; font-size: 22px; color: var(--cream); }
.hstat-l { font-size: 10px; color: var(--muted); }

/* Sections */
.section { margin-bottom: 40px; }
.section-head {
  display: flex;
  align-items: flex-end;
  justify-content: space-between;
  margin-bottom: 18px;
  flex-wrap: wrap;
  gap: 12px;
}
.section-title {
  font-size: 26px;
  font-weight: 800;
  letter-spacing: -0.03em;
  margin-top: 4px;
}
.section-actions {
  display: flex;
  align-items: center;
  gap: 12px;
  flex-wrap: wrap;
}
.tabs-row { display: flex; gap: 6px; flex-wrap: wrap; }
.tab-btn {
  padding: 6px 14px;
  border-radius: 999px;
  border: 1px solid var(--line);
  background: transparent;
  color: var(--muted);
  font-size: 12px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.15s;
}
.tab-btn:hover { border-color: var(--line-strong); color: var(--cream); }
.tab-btn.active { background: rgba(255,94,26,0.12); border-color: rgba(255,94,26,0.3); color: var(--orange); }

.link-btn {
  font-size: 12px;
  font-weight: 600;
  color: var(--orange);
  white-space: nowrap;
}
.link-btn:hover { color: var(--yellow); }

/* Grids */
.quick-grid {
  display: grid;
  grid-template-columns: repeat(8, 1fr);
  gap: 8px;
}
.qa-btn {
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 16px 8px 14px;
  border-radius: var(--radius-lg);
  border: 1px solid var(--line);
  background: var(--card);
  box-shadow: 0 6px 18px -12px rgba(92,55,25,0.25);
  cursor: pointer;
  gap: 6px;
  transition: border-color 0.15s, transform 0.15s, background 0.15s;
}
.qa-btn:hover { border-color: rgba(255,94,26,0.35); transform: translateY(-3px); box-shadow: var(--shadow-card); }
.qa-icon { font-size: 24px; width: 50px; height: 50px; border-radius: 16px; display: grid; place-items: center; }
.qa-label { font-size: 12.5px; font-weight: 700; text-align: center; }
.qa-count { font-size: 11px; color: var(--muted); }

.pros-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; }
.lojas-home-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; }
@media (max-width: 1100px) and (min-width: 769px) { .lojas-home-grid { grid-template-columns: repeat(2, 1fr); } }
.premium-empty { display: flex; flex-direction: column; align-items: center; gap: 8px; padding: 40px 0; }
.premium-empty .pe-icon { font-size: 36px; opacity: 0.4; }
.premium-empty p { font-size: 13px; color: var(--muted); }

.events-grid {
  display: grid;
  grid-template-columns: 1.6fr 1fr;
  gap: 12px;
}
.events-col { display: flex; flex-direction: column; gap: 12px; }

.projs-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }

.two-col-section { display: grid; grid-template-columns: 1.2fr 1fr; gap: 24px; }
.two-col-section.uma-coluna { grid-template-columns: 1fr; }
.vagas-list { display: flex; flex-direction: column; gap: 10px; }

.feed-grid { display: grid; grid-template-columns: 1fr 1fr; grid-auto-rows: 100px; gap: 8px; }
.feed-item {
  border-radius: var(--radius-md);
  position: relative;
  overflow: hidden;
  cursor: pointer;
  transition: transform 0.2s;
}
.feed-item:hover { transform: scale(1.02); }
.feed-item.tall { grid-row: span 2; }
.feed-item.wide { grid-column: span 2; }
.feed-overlay {
  position: absolute; inset: 0;
  background: linear-gradient(to top, rgba(0,0,0,0.6), transparent);
}
.feed-info {
  position: absolute; bottom: 8px; left: 10px; z-index: 1;
}
.feed-author { font-size: 11px; font-weight: 600; color: white; }
.feed-time { font-family: var(--mono); font-size: 9px; color: rgba(255,255,255,0.6); text-transform: uppercase; }

.skeleton-row { color: var(--muted); font-size: 13px; padding: 20px 0; }

@media (max-width: 768px) {
  .home { padding: 16px; }

  .hero { height: 340px; margin-bottom: 20px; }
  .hero-content { left: 18px; right: 18px; top: 22px; transform: none; }
  .hero-overlay { background: linear-gradient(180deg, rgba(255,248,240,0.9) 0%, rgba(255,248,240,0.6) 55%, rgba(255,248,240,0) 80%); }
  .hero-title { font-size: 27px; }
  .hero-search { height: 50px; }
  .sun { width: 58px; height: 58px; top: auto; bottom: 150px; right: 6%; }
  .kite, .cloud { display: none; }
  .morro { transform: scale(0.8); transform-origin: bottom right; }
  .hero-sub { font-size: 13px; display: none; }
  .hero-search { max-width: 100%; }
  .hero-stats { display: none; }

  .section { margin-bottom: 28px; }
  .section-title { font-size: 20px; }
  .section-actions .tabs-row { display: none; }

  .quick-grid { grid-template-columns: repeat(4, 1fr); gap: 6px; }
  .qa-btn { padding: 10px 4px; }
  .qa-icon { font-size: 20px; }

  .pros-grid { grid-template-columns: repeat(2, 1fr); gap: 10px; }
  .lojas-home-grid { display: flex; overflow-x: auto; scroll-snap-type: x mandatory; gap: 12px; padding-bottom: 6px; }
  .lojas-home-grid > * { flex: 0 0 78%; scroll-snap-align: start; }

  .events-grid { grid-template-columns: 1fr; }
  .events-col { display: none; }

  .projs-grid { grid-template-columns: 1fr; }

  .two-col-section { grid-template-columns: 1fr; gap: 28px; }
  .feed-col { display: none; }
  .ranking-scroll { gap: 10px; }
  .ranking-card { min-width: 160px; }
  .chamados-preview { gap: 8px; }
}

/* Ranking */
.ranking-scroll {
  display: flex;
  gap: 14px;
  overflow-x: auto;
  padding-bottom: 8px;
  scrollbar-width: none;
}
.ranking-scroll::-webkit-scrollbar { display: none; }

.ranking-card {
  min-width: 180px;
  background: var(--card);
  border: 1px solid var(--line);
  border-radius: var(--radius-lg);
  padding: 16px;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 8px;
  flex-shrink: 0;
  text-align: center;
}

.rank-pos {
  font-size: 22px;
  line-height: 1;
}

.rank-avatar {
  width: 44px; height: 44px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--orange), var(--yellow));
  color: #fff;
  font-size: 14px;
  font-weight: 800;
  display: flex;
  align-items: center;
  justify-content: center;
}

.rank-info { display: flex; flex-direction: column; align-items: center; gap: 3px; }
.rank-name { font-size: 13px; font-weight: 700; color: var(--cream); }
.rank-pts { font-size: 18px; font-weight: 900; color: var(--orange); font-family: var(--mono); }
.rank-desc { font-size: 11px; color: var(--muted); display: flex; flex-direction: column; gap: 2px; }

/* Chamados preview */
.chamados-preview {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.chamado-pill {
  display: flex;
  align-items: center;
  gap: 12px;
  background: var(--card);
  border: 1px solid var(--line);
  border-radius: var(--radius-lg);
  padding: 14px 16px;
  cursor: pointer;
  transition: border-color 0.2s, transform 0.15s;
}
.chamado-pill:hover {
  border-color: var(--orange);
  transform: translateX(4px);
}

.pill-urgencia { font-size: 18px; flex-shrink: 0; }
.pill-titulo { flex: 1; font-size: 14px; font-weight: 600; color: var(--cream); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.pill-cat {
  font-size: 11px;
  color: var(--muted);
  background: var(--bg);
  border: 1px solid var(--line);
  padding: 3px 8px;
  border-radius: var(--radius-full);
  flex-shrink: 0;
}
</style>
