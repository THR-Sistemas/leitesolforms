<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSolProrrogacaoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('SOL_PRORROGACAO', function (Blueprint $table) {
            $table->increments('ID_SOL_PRORROGACAO');
            $table->string('CNPJ', 18);
            $table->string('RAZAO_SOCIAL', 100);
            $table->string('NOTA_FISCAL', 10);
            $table->string('NOTA_FISCAL_SERIE', 10)->nullable();
            $table->string('DATA_VENCIMENTO_ORIGINAL', 10);
            $table->string('CONTATO', 100);
            $table->string('TELEFONE', 15);
            $table->string('EMAIL', 100);
            $table->string('JUSTIFICATIVA', 500);
            $table->string('OBSERVACAO', 500)->nullable();
            $table->timestampTz('CREATED_AT');
            $table->timestampTz('UPDATED_AT');

            $table->unsignedInteger('ID_MOTIVO_SOL_PRORROGACAO');
            $table->foreign('ID_MOTIVO_SOL_PRORROGACAO')->references('ID_MOTIVO_SOL_PRORROGACAO')->on('MOTIVO_SOL_PRORROGACAO');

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
        Schema::dropIfExists('SOL_PRORROGACAO');
        Schema::table('SOL_PRORROGACAO', function (Blueprint $table) {
            $table->dropForeign('atendimento_sol_prorrogacao_id_motivo_sol_prorrogacao_foreign');
            $table->dropForeign('atendimento_sol_prorrogacao_id_status_solicitacao_foreign');
        });
    }
}
