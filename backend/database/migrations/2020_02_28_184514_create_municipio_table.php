<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMunicipioTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ATENDIMENTO.MUNICIPIO', function (Blueprint $table) {
            $table->increments('ID_MUNICIPIO');
            $table->string('NOME');
            $table->string('UF', 2);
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
        Schema::dropIfExists('ATENDIMENTO.MUNICIPIO');
    }
}
