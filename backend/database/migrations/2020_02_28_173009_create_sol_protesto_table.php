<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSolProtestoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('SOL_PROTESTO', function (Blueprint $table) {
            $table->increments('ID_SOL_PROTESTO');
            $table->string('CNPJ', 18);
            $table->string('RAZAO_SOCIAL', 100);
            $table->string('NOTA_FISCAL', 10);
            $table->string('NOTA_FISCAL_SERIE', 10)->nullable();
            $table->string('PARCELA', 10)->nullable();
            $table->string('DATA_VENCIMENTO_ORIGINAL', 10);
            $table->string('VALOR', 100);
            $table->string('CONTATO', 100);
            $table->string('TELEFONE', 15);
            $table->string('EMAIL', 100);
            $table->string('JUSTIFICATIVA', 500);
            $table->string('FILE_AVISO_CARTORIO');
            $table->string('OBSERVACAO', 500)->nullable();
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
        Schema::dropIfExists('SOL_PROTESTO');
    }
}
