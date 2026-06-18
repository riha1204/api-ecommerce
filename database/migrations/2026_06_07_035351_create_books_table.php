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

            $table->foreignId('category_id')
                ->constrained('categories')
                ->cascadeOnDelete();

            $table->string('title');
            $table->string('author');
            $table->text('description')->nullable();
            $table->decimal('price', 12, 2);
            $table->string('cover')->nullable();

            $table->float('rating')->default(0);
            $table->integer('rating_count')->default(0);
            $table->integer('sold_count')->default(0);
            $table->integer('searched_count')->default(0);
            $table->enum('section', ['rekomendasi', 'best_seller', 'populer', 'umum'])
                  ->default('umum');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};