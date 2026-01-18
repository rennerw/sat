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
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('cpf', length: 14)->unique();
            $table->string('telefone', length: 14);
            $table->string('email');
            $table->string('cep', length: 9);
            $table->string('rua');
            $table->string('bairro');
            $table->string('numero', length: 10);
            $table->string('complemento')->nullable();
            $table->string('cidade');
            $table->string('uf', length: 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
