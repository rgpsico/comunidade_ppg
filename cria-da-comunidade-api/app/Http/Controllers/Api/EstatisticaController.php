<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Avaliacao;
use App\Models\Evento;
use App\Models\Loja;
use App\Models\Profissional;
use App\Models\Projeto;
use App\Models\Vaga;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * Números reais do portal (COUNT/AVG no banco), usados nos contadores da home, do menu e dos cabeçalhos.
 * Usa os mesmos filtros das listagens públicas, para o número bater com o que a pessoa vê na página.
 */
class EstatisticaController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $cid = $request->integer('comunidade_id') ?: null;

        $dados = Cache::remember('estatisticas:' . ($cid ?? 'todas'), 60, function () use ($cid) {
            $daComunidade = fn ($q) => $cid ? $q->where('comunidade_id', $cid) : $q;

            $vagas = $daComunidade(Vaga::query()->vigentes());
            $porTipo = (clone $vagas)->selectRaw('tipo, count(*) as total')->groupBy('tipo')->pluck('total', 'tipo');

            $eventos = $daComunidade(Evento::query()->where('ativo', true)->proximos());
            $tz = 'America/Sao_Paulo';

            $avaliacoes = Avaliacao::query();

            return [
                'profissionais'      => $daComunidade(Profissional::query()->where('ativo', true))->count(),
                'lojas'              => $daComunidade(Loja::query()->where('ativo', true))->count(),
                'projetos'           => $daComunidade(Projeto::query()->where('ativo', true))->count(),
                'vagas'              => (clone $vagas)->count(),
                'vagas_hoje'         => (clone $vagas)->where('created_at', '>=', now($tz)->startOfDay()->utc())->count(),
                'vagas_urgentes'     => (clone $vagas)->where('urgente', true)->count(),
                'vagas_por_tipo'     => $porTipo,
                'vaga_validade_dias' => Vaga::VALIDADE_DIAS,
                'eventos'            => (clone $eventos)->count(),
                'eventos_mes'        => (clone $eventos)->where('data_hora', '<=', now($tz)->endOfMonth())->count(),
                'avaliacoes'         => (clone $avaliacoes)->count(),
                'avaliacao_media'    => round((float) (clone $avaliacoes)->avg('nota'), 1),
            ];
        });

        return response()->json($dados);
    }
}
