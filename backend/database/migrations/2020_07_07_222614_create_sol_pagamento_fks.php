<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSolPagamentoFks extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('SOL_PAGAMENTO', function (Blueprint $table) {
            $isDevelopment = app()->environment() == 'development';

            $table->unsignedInteger('ID_STATUS_SOLICITACAO')->nullable($isDevelopment ? true : false);
            $table->foreign('ID_STATUS_SOLICITACAO')->references('ID_STATUS_SOLICITACAO')->on('STATUS_SOLICITACAO');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('SOL_PAGAMENTO', function (Blueprint $table) {
            $table->dropForeign('atendimento_sol_pagamento_id_status_solicitacao_foreign');
        });
    }
}
