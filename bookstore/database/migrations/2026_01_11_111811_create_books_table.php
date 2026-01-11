<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('books', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->string('author');
        $table->text('description')->nullable();
        $table->decimal('price', 10, 2); // Цена (10 цифр, 2 после запятой)
        $table->string('cover_image')->nullable(); // Путь к картинке
        $table->decimal('rating', 3, 2)->default(0); // Рейтинг (например 4.50)
        
        // Связь с категорией
        $table->foreignId('category_id')
              ->constrained()
              ->cascadeOnDelete();
              
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
