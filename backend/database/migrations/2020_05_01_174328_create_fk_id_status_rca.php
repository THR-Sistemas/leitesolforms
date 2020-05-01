<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFkIdStatusRca extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ATENDIMENTO.RCA', function (Blueprint $table) {
            $table->unsignedInteger('ID_STATUS_RCA');
            $table->foreign('ID_STATUS_RCA')->references('ID_STATUS_RCA')->on('ATENDIMENTO.STATUS_RCA');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ATENDIMENTO.RCA', function (Blueprint $table) {
            $table->dropColumn('ID_STATUS_RCA');
            $table->dropForeign('atendimento_sol_prorrogacao_id_status_rca_foreign');
        });
    }
}
