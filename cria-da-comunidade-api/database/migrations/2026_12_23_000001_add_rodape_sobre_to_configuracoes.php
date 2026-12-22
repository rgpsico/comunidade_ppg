<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Dados do rodapé e da página "Sobre" (editáveis no admin em Configurações).
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('configuracoes', function (Blueprint $table) {
            $table->string('email_contato', 150)->nullable()->after('itens_por_pagina');
            $table->string('facebook_url', 255)->nullable()->after('email_contato');
            $table->string('instagram_url', 255)->nullable()->after('facebook_url');
            $table->text('sobre_texto')->nullable()->after('instagram_url');
        });
    }

    public function down(): void
    {
        Schema::table('configuracoes', function (Blueprint $table) {
            $table->dropColumn(['email_contato', 'facebook_url', 'instagram_url', 'sobre_texto']);
        });
    }
};
