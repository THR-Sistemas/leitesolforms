<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSolPagamentoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('SOL_PAGAMENTO', function (Blueprint $table) {
            $table->increments('ID_SOL_PAGAMENTO');
            $table->string('CNPJ', 18);
            $table->string('RAZAO_SOCIAL', 100);
            $table->string('NOTA_FISCAL', 10);
            $table->string('NOTA_FISCAL_SERIE', 10)->nullable();
            $table->string('DATA_EMISSAO', 10);
            $table->string('VALOR', 100);
            $table->string('CONTATO', 100);
            $table->string('TELEFONE', 15);
            $table->string('EMAIL', 100);
            $table->string('BANCO', 100);
            $table->string('AGENCIA', 100);
            $table->string('CONTA_CORRENTE', 100);
            $table->string('FILE_NFD');
            $table->string('OBSERVACAO', 500)->nullable();
            $table->timestampTz('CREATED_AT');
            $table->timestampTz('UPDATED_AT');

            $table->unsignedInteger('ID_STATUS_SOLICITACAO');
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
        Schema::dropIfExists('SOL_PAGAMENTO');
        Schema::table('SOL_PAGAMENTO', function (Blueprint $table) {
            $table->dropForeign('atendimento_sol_pagamento_id_status_solicitacao_foreign');
        });
    }
}
