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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('isbn')->unique();
            $table->string('title');
            $table->string('author');
            $table->string('category');
            $table->string('publisher')->nullable();
            $table->year('publication_year')->nullable();
            $table->string('rack_number')->nullable();
            $table->integer('total_quantity');
            $table->integer('available_quantity');
            $table->text('description')->nullable();
            $table->string('cover_image')->nullable();
            $table->timestamps();
            
            $table->index('isbn');
            $table->index('title');
            $table->index('author');
            $table->index('category');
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
