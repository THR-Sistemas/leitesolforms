<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRcaFks extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('RCA', function (Blueprint $table) {
            $isDevelopment = app()->environment() == 'development';

            $table->unsignedInteger('ID_STATUS_RCA')->nullable($isDevelopment ? true : false);
            $table->foreign('ID_STATUS_RCA')->references('ID_STATUS_RCA')->on('STATUS_RCA');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('RCA', function (Blueprint $table) {
            $table->dropForeign('atendimento_sol_prorrogacao_id_status_rca_foreign');
        });
    }
}
