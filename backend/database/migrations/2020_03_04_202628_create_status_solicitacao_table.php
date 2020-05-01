<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStatusSolicitacaoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('STATUS_SOLICITACAO', function (Blueprint $table) {
            $table->increments('ID_STATUS_SOLICITACAO');
            $table->string('NOME');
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
        Schema::dropIfExists('STATUS_SOLICITACAO');
    }
}
