<?php

use App\Http\Controllers\Api\AnalyticsController;
use App\Http\Controllers\Api\ArtigoController;
use App\Http\Controllers\Api\InformativoController;
use App\Http\Controllers\Api\FeedPostController;
use App\Http\Controllers\Api\AvaliacaoController;
use App\Http\Controllers\Api\ComentarioController;
use App\Http\Controllers\Api\CurriculoController;
use App\Http\Controllers\Api\ProdutoController;
use App\Http\Controllers\Api\AssistenteProdutoController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ComunidadeController;
use App\Http\Controllers\Api\EventoController;
use App\Http\Controllers\Api\LojaController;
use App\Http\Controllers\Api\ProfissionalController;
use App\Http\Controllers\Api\ProjetoController;
use App\Http\Controllers\Api\VagaController;
use App\Http\Controllers\Api\PatrocinadorController;
use App\Http\Controllers\Api\ConfiguracaoController;
use App\Http\Controllers\Api\ChamadoController;
use App\Http\Controllers\Api\PeladaController;
use App\Http\Controllers\Api\QuadraController;
use App\Http\Controllers\Api\CadastroProfissionalController;
use App\Http\Controllers\Api\MototaxiController;
use App\Http\Controllers\Api\EstatisticaController;
use Illuminate\Support\Facades\Route;

// Analytics — pública (user_id preenchido quando há token válido)
Route::post('analytics/track', [AnalyticsController::class, 'track']);

// Cadastro rápido de profissionais (assistente do link compartilhado) — público, com limite por IP
Route::post('cadastro-profissional', [CadastroProfissionalController::class, 'store'])->middleware('throttle:20,60');
Route::post('cadastro-profissional/progresso', [CadastroProfissionalController::class, 'progresso'])->middleware('throttle:60,60');

// Mototáxi: lista com status online, cadastro por link e painel do mototaxista (o token do link é a chave)
Route::get('mototaxis', [MototaxiController::class, 'index']);
Route::post('mototaxi/cadastro', [MototaxiController::class, 'cadastro'])->middleware('throttle:20,60');
Route::get('mototaxi/painel/{token}', [MototaxiController::class, 'painel'])->middleware('throttle:60,1');
Route::post('mototaxi/painel/{token}/ping', [MototaxiController::class, 'ping'])->middleware('throttle:30,1');
Route::post('mototaxi/painel/{token}/offline', [MototaxiController::class, 'offline'])->middleware('throttle:30,1');

// Auth — públicas
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login',    [AuthController::class, 'login']);
});

// Avaliações e comentários — leitura pública, escrita requer auth
Route::get('{tipo}/{id}/avaliacoes',  [AvaliacaoController::class, 'index'])->where('tipo', 'profissionais|eventos|projetos|lojas|vagas|artigos');
Route::get('{tipo}/{id}/comentarios', [ComentarioController::class, 'index'])->where('tipo', 'profissionais|eventos|projetos|lojas|vagas|artigos');

// Patrocinador e configurações — públicas
Route::get('patrocinador-ativo', [PatrocinadorController::class, 'ativo']);
Route::get('configuracoes',      [ConfiguracaoController::class, 'index']);
Route::get('estatisticas',       [EstatisticaController::class, 'index']);

// Chamados Comunitários
Route::get('chamados',                         [ChamadoController::class, 'index']);
Route::get('chamados-ranking',                 [ChamadoController::class, 'ranking']);
Route::get('chamados/{id}',                    [ChamadoController::class, 'show']);
Route::post('chamados',                        [ChamadoController::class, 'store'])->middleware('auth:sanctum');
Route::post('chamados/{id}/aceitar',           [ChamadoController::class, 'aceitar'])->middleware('auth:sanctum');
Route::post('chamados/{id}/resolver',          [ChamadoController::class, 'resolver'])->middleware('auth:sanctum');
Route::post('chamados/{id}/doacoes',           [ChamadoController::class, 'doacao'])->middleware('auth:sanctum');

// Futebol (peladas) — leitura pública
Route::get('peladas',            [PeladaController::class, 'index']);
Route::get('peladas/{pelada}',   [PeladaController::class, 'show']);
Route::get('quadras',            [QuadraController::class, 'index']);

// Rotas públicas de leitura
Route::get('comunidades',          [ComunidadeController::class, 'index']);
Route::get('comunidades/{comunidade}', [ComunidadeController::class, 'show']);

Route::get('profissionais',                  [ProfissionalController::class, 'index']);
Route::get('profissionais/{profissional}',   [ProfissionalController::class, 'show']);

Route::get('eventos',              [EventoController::class, 'index']);
Route::get('eventos/{evento}',     [EventoController::class, 'show']);

Route::get('projetos',             [ProjetoController::class, 'index']);
Route::get('projetos/{projeto}',   [ProjetoController::class, 'show']);

Route::get('vagas',                [VagaController::class, 'index']);
Route::get('vagas/{vaga}',         [VagaController::class, 'show']);

Route::get('lojas',                [LojaController::class, 'index']);
Route::get('lojas/{loja}',         [LojaController::class, 'show']);
Route::post('interesse',           [LojaController::class, 'interesse'])->middleware('throttle:10,1');
// Assistente de dúvidas do produto (público; cada mensagem custa uma chamada de IA)
Route::post('produtos/{produto}/assistente', AssistenteProdutoController::class)->middleware('throttle:15,1');

Route::get('artigos',              [ArtigoController::class, 'index']);
Route::get('artigos/{artigo}',     [ArtigoController::class, 'show']);

Route::get('feed-posts',           [FeedPostController::class, 'index']);

Route::get('informativos',              [InformativoController::class, 'index']);
Route::get('informativos/{informativo}', [InformativoController::class, 'show']);

// Rotas protegidas por Sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::post('auth/logout',      [AuthController::class, 'logout']);
    Route::get('auth/me',           [AuthController::class, 'me']);
    Route::put('auth/profile',      [AuthController::class, 'updateProfile']);

    // Profissionais
    Route::post('profissionais',                   [ProfissionalController::class, 'store']);
    Route::put('profissionais/{profissional}',      [ProfissionalController::class, 'update']);
    Route::delete('profissionais/{profissional}',   [ProfissionalController::class, 'destroy']);

    // Futebol (peladas)
    Route::post('peladas',                                   [PeladaController::class, 'store']);
    Route::put('peladas/{pelada}',                           [PeladaController::class, 'update']);
    Route::delete('peladas/{pelada}',                        [PeladaController::class, 'destroy']);
    Route::post('peladas/{pelada}/entrar',                   [PeladaController::class, 'entrar']);
    Route::delete('peladas/{pelada}/sair',                   [PeladaController::class, 'sair']);
    Route::post('peladas/{pelada}/voltar-fila',              [PeladaController::class, 'voltarFila']);
    Route::post('peladas/{pelada}/convidados',               [PeladaController::class, 'convidado']);
    Route::delete('peladas/{pelada}/jogadores/{jogador}',    [PeladaController::class, 'removerJogador']);
    Route::post('peladas/{pelada}/rodizio',                  [PeladaController::class, 'rodizio']);
    Route::post('peladas/{pelada}/zerar',                    [PeladaController::class, 'zerar']);

    // Eventos
    Route::post('eventos',                    [EventoController::class, 'store']);
    Route::post('eventos/{evento}/rsvp',      [EventoController::class, 'rsvp']);
    Route::delete('eventos/{evento}',         [EventoController::class, 'destroy']);

    // Projetos
    Route::post('projetos',                       [ProjetoController::class, 'store']);
    Route::put('projetos/{projeto}',              [ProjetoController::class, 'update']);
    Route::post('projetos/{projeto}/apoiar',       [ProjetoController::class, 'apoiar']);
    Route::delete('projetos/{projeto}',            [ProjetoController::class, 'destroy']);

    // Vagas
    Route::post('vagas',                          [VagaController::class, 'store']);
    Route::put('vagas/{vaga}',                    [VagaController::class, 'update']);
    Route::post('vagas/{vaga}/candidatar',        [VagaController::class, 'candidatar']);
    Route::delete('vagas/{vaga}',                 [VagaController::class, 'destroy']);

    // Lojas
    Route::post('lojas',                          [LojaController::class, 'store']);
    Route::put('lojas/{loja}',                    [LojaController::class, 'update']);
    Route::delete('lojas/{loja}',                 [LojaController::class, 'destroy']);

    // Produtos
    Route::post('lojas/{loja}/produtos',          [ProdutoController::class, 'store']);
    Route::post('produtos/{produto}',             [ProdutoController::class, 'update']);
    Route::get('produtos/{produto}/privado',      [ProdutoController::class, 'privado']);
    Route::delete('produtos/{produto}',           [ProdutoController::class, 'destroy']);

    // Avaliações (escrita)
    Route::post('{tipo}/{id}/avaliacoes',         [AvaliacaoController::class, 'store'])->where('tipo', 'profissionais|eventos|projetos|lojas|vagas|artigos');
    Route::delete('avaliacoes/{avaliacao}',       [AvaliacaoController::class, 'destroy']);

    // Comentários (escrita)
    Route::post('{tipo}/{id}/comentarios',        [ComentarioController::class, 'store'])->where('tipo', 'profissionais|eventos|projetos|lojas|vagas|artigos');
    Route::delete('comentarios/{comentario}',     [ComentarioController::class, 'destroy']);

    // Currículos
    Route::get('curriculos/meu',                  [CurriculoController::class, 'meu']);
    Route::post('curriculos',                     [CurriculoController::class, 'store']);
    Route::post('curriculos/pdf',                 [CurriculoController::class, 'uploadPdf']);
    Route::put('curriculos',                      [CurriculoController::class, 'update']);
    Route::delete('curriculos',                   [CurriculoController::class, 'destroy']);
});
