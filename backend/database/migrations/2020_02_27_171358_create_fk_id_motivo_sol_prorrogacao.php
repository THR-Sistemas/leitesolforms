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
        //Schema::disableForeignKeyConstraints();
        Schema::table('ATENDIMENTO.SOL_PRORROGACAO', function (Blueprint $table) {
            $table->unsignedInteger('ID_MOTIVO_SOL_PRORROGACAO');
            $table->foreign('ID_MOTIVO_SOL_PRORROGACAO')->references('ID_MOTIVO_SOL_PRORROGACAO')->on('ATENDIMENTO.MOTIVO_SOL_PRORROGACAO');
        });
        //Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //Schema::disableForeignKeyConstraints();
        Schema::table('ATENDIMENTO.SOL_PRORROGACAO', function (Blueprint $table) {
            //$table->dropColumn('ID_MOTIVO_SOL_PRORROGACAO');
            $table->dropForeign('atendimento_sol_prorrogacao_id_motivo_sol_prorrogacao_foreign');
        });
        //Schema::enableForeignKeyConstraints();
    }
}
