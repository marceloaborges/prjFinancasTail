<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('participantes', function (Blueprint $table) {
            $table->increments('id')->unsigned();
            $table->string('nome',100)->unique();
            $table->string('documento',14)->unique()->nullable();
            $table->string('telefone',11)->nullable();
            $table->string('email',255)->nullable();
            $table->string('cep',8)->nullable();
            $table->string('logradouro',255)->nullable();
            $table->string('numero',20)->nullable();
            $table->string('complemento',100)->nullable();
            $table->string('bairro',100)->nullable();
            $table->integer('cidade_id')->unsigned()->nullable();
            $table->foreign('cidade_id')
                ->references('id')
                ->on('cidades');
            $table->text('observacao')->nullable();
            $table->timestamps();
            $table->integer('user_add')->nullable();
            $table->integer('user_upd')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('participantes');
    }
};
