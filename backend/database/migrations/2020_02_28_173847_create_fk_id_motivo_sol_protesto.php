<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFkIdMotivoSolProtesto extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ATENDIMENTO.SOL_PROTESTO', function (Blueprint $table) {
            $table->unsignedInteger('ID_MOTIVO_SOL_PROTESTO');
            $table->foreign('ID_MOTIVO_SOL_PROTESTO')->references('ID_MOTIVO_SOL_PROTESTO')->on('ATENDIMENTO.MOTIVO_SOL_PROTESTO');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ATENDIMENTO.SOL_PROTESTO', function (Blueprint $table) {
            $table->dropColumn('ID_MOTIVO_SOL_PROTESTO');
            $table->dropForeign('atendimento_sol_protesto_id_motivo_sol_protesto_foreign');
        });
    }
}
