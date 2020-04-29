<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFkIdStatusSolicitacao extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ATENDIMENTO.SOL_PRORROGACAO', function (Blueprint $table) {
            $table->unsignedInteger('ID_STATUS_SOLICITACAO');
            $table->foreign('ID_STATUS_SOLICITACAO')->references('ID_STATUS_SOLICITACAO')->on('ATENDIMENTO.STATUS_SOLICITACAO');
        });

        Schema::table('ATENDIMENTO.SOL_PAGAMENTO', function (Blueprint $table) {
            $table->unsignedInteger('ID_STATUS_SOLICITACAO');
            $table->foreign('ID_STATUS_SOLICITACAO')->references('ID_STATUS_SOLICITACAO')->on('ATENDIMENTO.STATUS_SOLICITACAO');
        });

        Schema::table('ATENDIMENTO.SOL_PROTESTO', function (Blueprint $table) {
            $table->unsignedInteger('ID_STATUS_SOLICITACAO');
            $table->foreign('ID_STATUS_SOLICITACAO')->references('ID_STATUS_SOLICITACAO')->on('ATENDIMENTO.STATUS_SOLICITACAO');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ATENDIMENTO.SOL_PRORROGACAO', function (Blueprint $table) {
            $table->dropColumn('ID_STATUS_SOLICITACAO');
            $table->dropForeign('atendimento_sol_prorrogacao_id_status_solicitacao_foreign');
        });

        Schema::table('ATENDIMENTO.SOL_PAGAMENTO', function (Blueprint $table) {
            $table->dropColumn('ID_STATUS_SOLICITACAO');
            $table->dropForeign('atendimento_sol_pagamento_id_status_solicitacao_foreign');
        });

        Schema::table('ATENDIMENTO.SOL_PROTESTO', function (Blueprint $table) {
            $table->dropColumn('ID_STATUS_SOLICITACAO');
            $table->dropForeign('atendimento_sol_protesto_id_status_solicitacao_foreign');
        });
    }
}
