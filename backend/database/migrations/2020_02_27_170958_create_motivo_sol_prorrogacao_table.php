<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMotivoSolProrrogacaoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ATENDIMENTO.MOTIVO_SOL_PRORROGACAO', function (Blueprint $table) {
            $table->increments('ID_MOTIVO_SOL_PRORROGACAO');
            $table->string('NOME', 100);
            $table->timestampTz('CREATED_AT');
            $table->timestampTz('UPDATED_AT');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ATENDIMENTO.MOTIVO_SOL_PRORROGACAO');
    }
}
