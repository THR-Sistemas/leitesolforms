<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStatusRcaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ATENDIMENTO.STATUS_RCA', function (Blueprint $table) {
            $table->increments('ID_STATUS_RCA');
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
        Schema::dropIfExists('ATENDIMENTO.STATUS_RCA');
    }
}
