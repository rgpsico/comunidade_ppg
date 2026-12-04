<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// O portal passou a ter tema claro. Configurações que ainda usam as cores escuras de fábrica
// passam para as novas cores de fábrica; cores personalizadas por uma comunidade ficam como estão.
return new class extends Migration
{
    private array $escuro = [
        'cor_secundaria' => '#FFD23F', 'cor_destaque' => '#2BD96B', 'cor_fundo' => '#0D0B09',
        'cor_card' => '#1C1916', 'cor_texto' => '#F5F0E8', 'cor_muted' => '#8B847B',
    ];

    private array $claro = [
        'cor_secundaria' => '#FFC83D', 'cor_destaque' => '#1FBF5B', 'cor_fundo' => '#FFF8F0',
        'cor_card' => '#FFFFFF', 'cor_texto' => '#2A1C12', 'cor_muted' => '#7B6A5B',
    ];

    public function up(): void
    {
        DB::table('configuracoes')->where($this->escuro)->update($this->claro);
    }

    public function down(): void
    {
        DB::table('configuracoes')->where($this->claro)->update($this->escuro);
    }
};
