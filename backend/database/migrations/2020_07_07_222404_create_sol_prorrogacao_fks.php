<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSolProrrogacaoFks extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('SOL_PRORROGACAO', function (Blueprint $table) {
            $isDevelopment = app()->environment() == 'development';

            $table->unsignedInteger('ID_MOTIVO_SOL_PRORROGACAO')->nullable($isDevelopment ? true : false);
            $table->foreign('ID_MOTIVO_SOL_PRORROGACAO')->references('ID_MOTIVO_SOL_PRORROGACAO')->on('MOTIVO_SOL_PRORROGACAO');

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
        Schema::table('SOL_PRORROGACAO', function (Blueprint $table) {
            $table->dropForeign('atendimento_sol_prorrogacao_id_motivo_sol_prorrogacao_foreign');
            $table->dropForeign('atendimento_sol_prorrogacao_id_status_solicitacao_foreign');
        });
    }
}
