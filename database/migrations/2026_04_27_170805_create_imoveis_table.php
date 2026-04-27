<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('imoveis', function (Blueprint $table) {
            $table->id();
            $table->string('titulo', 200);
            $table->decimal('valor', 12, 2);
            $table->unsignedBigInteger('bairro_id');
            $table->enum('tipo', ['casa', 'apartamento', 'condominio'])->default('casa');
            $table->enum('status', ['venda', 'aluguel'])->default('venda');
            $table->text('descricao')->nullable();
            $table->integer('quartos')->default(1);
            $table->integer('banheiros')->default(1);
            $table->integer('area')->nullable();
            $table->text('caracteristicas')->nullable();
            $table->text('imagens')->nullable();
            $table->boolean('ativo')->default(true);
            $table->timestamps();
            
            // Foreign key
            $table->foreign('bairro_id')->references('id')->on('bairros')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('imoveis');
    }
};