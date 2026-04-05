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
            $table->string('isbn')->unique()->nullable();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->foreignId('author_id')->nullable()->constrained('users')->onDelete('set null'); // If author is a user
            $table->string('author_name')->nullable(); // For non-user authors
            $table->string('publisher')->nullable();
            $table->year('published_year')->nullable();
            $table->string('language')->default('id');
            $table->integer('stock')->default(1);
            $table->integer('available_stock')->default(1);
            $table->enum('condition', ['good', 'fair', 'damaged', 'lost'])->default('good');
            $table->decimal('price', 10, 2)->default(0);
            $table->string('cover_image')->nullable();
            $table->string('file_path')->nullable(); // For digital books
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->foreignId('rack_id')->nullable()->constrained()->onDelete('set null');
            $table->boolean('is_digital')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['isbn', 'slug', 'is_active']);
            $table->index(['category_id', 'rack_id']);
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
