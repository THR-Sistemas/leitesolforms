<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFkIdMotivoSolProrrogacao extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ATENDIMENTO.SOL_PRORROGACAO', function (Blueprint $table) {
            $table->integer('ID_MOTIVO_SOL_PRORROGACAO');
            $table->foreign('ID_MOTIVO_SOL_PRORROGACAO')->references('ID_MOTIVO_SOL_PRORROGACAO')->on('ATENDIMENTO.MOTIVO_SOL_PRORROGACAO');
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
            $table->dropColumn('ID_MOTIVO_SOL_PRORROGACAO');
            $table->dropForeign('atendimento_sol_prorrogacao_id_motivo_sol_prorrogacao_foreign');
        });
    }
}
