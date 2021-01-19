<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSolProtestoFks extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('SOL_PROTESTO', function (Blueprint $table) {
            $isDevelopment = app()->environment() == 'development';

            $table->unsignedInteger('ID_MOTIVO_SOL_PROTESTO')->nullable($isDevelopment ? true : false);
            $table->foreign('ID_MOTIVO_SOL_PROTESTO')->references('ID_MOTIVO_SOL_PROTESTO')->on('MOTIVO_SOL_PROTESTO');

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
        Schema::table('SOL_PROTESTO', function (Blueprint $table) {
            $table->dropForeign('atendimento_sol_protesto_id_motivo_sol_protesto_foreign');
            $table->dropForeign('atendimento_sol_protesto_id_status_solicitacao_foreign');
        });
    }
}
