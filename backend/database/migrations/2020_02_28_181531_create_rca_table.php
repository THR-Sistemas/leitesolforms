<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRcaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RCA', function (Blueprint $table) {
            $table->increments('ID_RCA');
            $table->string('EMPRESA', 100);
            $table->string('ENDERECO', 100);
            $table->string('CIDADE', 100);
            $table->string('ESTADO', 2);
            $table->string('TELEFONE_CELULAR', 15);
            $table->string('TELEFONE_FIXO', 15)->nullable();
            $table->string('RESPONSAVEL_COMERCIAL', 100);
            $table->string('MARCAS_REPRESENTADAS', 200);
            $table->string('REGIAO_ATUACAO', 200);
            $table->string('FILE_CURRICULUM_APRESENTACAO')->nullable();
            $table->string('OBSERVACAO', 500)->nullable();
            $table->timestampTz('CREATED_AT');
            $table->timestampTz('UPDATED_AT');

            $table->unsignedInteger('ID_STATUS_RCA');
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
        Schema::dropIfExists('RCA');
        Schema::table('RCA', function (Blueprint $table) {
            $table->dropForeign('atendimento_sol_prorrogacao_id_status_rca_foreign');
        });
    }
}
