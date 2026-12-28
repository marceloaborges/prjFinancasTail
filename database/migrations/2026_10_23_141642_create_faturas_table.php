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
        Schema::create('faturas', function (Blueprint $table) {
            $table->increments('id')->unsigned();
            $table->integer('cartao_id')->unsigned()->nullable();
            $table->foreign('cartao_id')
                    ->references('id')
                    ->on('cartoes');
            $table->date('data_fechamento');
            $table->date('data_vencimento');
            $table->enum('status',['aberta','fechada','paga'])->default('aberta');
            $table->date('data_pagamento')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faturas');
    }
};
