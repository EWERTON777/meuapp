<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Executa a criação da tabela "produtos".
     */
    public function up(): void
    {
        Schema::create('produtos', function (Blueprint $table) {
            $table->id(); // ID automático (chave primária)
            $table->string('descricao'); // Descrição do produto
            $table->integer('qtd'); // Quantidade em estoque
            $table->decimal('preco_unitario', 10, 2); // Preço de custo
            $table->decimal('preco_venda', 10, 2); // Preço de venda
            $table->timestamps(); // Campos created_at e updated_at
        });
    }

    /**
     * Reverte a criação da tabela "produtos".
     */
    public function down(): void
    {
        Schema::dropIfExists('produtos');
    }
};
