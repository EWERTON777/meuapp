public function up(): void
{
    Schema::create('produtos', function (Blueprint $table) {
        $table->id();
        $table->string('descricao');
        $table->integer('qtd');
        $table->decimal('preco_unitario', 10, 2);
        $table->decimal('preco_venda', 10, 2);
        $table->timestamps();
    });
}
