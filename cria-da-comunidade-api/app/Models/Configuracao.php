<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Configuracao extends Model
{
    protected $table = 'configuracoes';

    protected $fillable = [
        'comunidade_id', 'nome_plataforma', 'logo_url', 'favicon_url',
        'cor_primaria', 'cor_secundaria', 'cor_destaque',
        'cor_fundo', 'cor_card', 'cor_texto', 'cor_muted',
        'listagem_tipo', 'itens_por_pagina',
        'email_contato', 'facebook_url', 'instagram_url', 'sobre_texto',
    ];

    public static function defaults(): array
    {
        return [
            'nome_plataforma'  => 'Cria da Comunidade',
            'logo_url'         => null,
            'favicon_url'      => null,
            'cor_primaria'     => '#FF5E1A',
            'cor_secundaria'   => '#FFC83D',
            'cor_destaque'     => '#1FBF5B',
            'cor_fundo'        => '#FFF8F0',
            'cor_card'         => '#FFFFFF',
            'cor_texto'        => '#2A1C12',
            'cor_muted'        => '#7B6A5B',
            'listagem_tipo'    => 'grade',
            'itens_por_pagina' => 20,
            // Rodapé e página "Sobre"
            'email_contato'    => null,
            'facebook_url'     => 'https://www.facebook.com/417364331751978',
            'instagram_url'    => null,
            'sobre_texto'      => null,
        ];
    }

    public function comunidade(): BelongsTo
    {
        return $this->belongsTo(Comunidade::class);
    }
}
