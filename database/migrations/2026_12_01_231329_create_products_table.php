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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            $table->string('name');
            $table->text('description')->nullable();

            $table->decimal('cost_price', 12, 2)->nullable();
            $table->decimal('selling_price', 12, 2);

            $table->unsignedInteger('stock')->default(0);
            $table->unsignedInteger('minimum_stock')->default(0);

            $table->string('unit', 30)->default('pcs');
            $table->string('photo')->nullable();

            $table->boolean('is_active')->default(true);
            $table->timestamps();

             // Index untuk pencarian dan filter
            $table->index('category_id');
            $table->index('is_active');
            $table->index('stock');

            // Composite index untuk filter produk berdasarkan kategori dan status
            $table->index(['category_id', 'is_active']);

            // Fulltext index untuk pencarian nama dan deskripsi produk
            $table->fullText(['name', 'description']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
