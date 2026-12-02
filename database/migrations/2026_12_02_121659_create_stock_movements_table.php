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
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')
                ->constrained('products')
                ->restrictOnDelete();

            // Jenis pergerakan stok
            $table->string('type'); // in, out, adjusment, sale, sale_cancel

            // Jumlah perubahan stok
            $table->unsignedInteger('quantity');

            // Stok sebelum dan sesudah perubahan
            $table->unsignedInteger('stock_before');
            $table->unsignedInteger('stock_after');

            // Keterangan perubahan stok
            $table->string('description')->nullable();

            // Referensi transaksi (opsional)
            $table->string('reference_type')->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();

            // User yang melakukan perubahan
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            // Index untuk pencarian dan filter
            $table->index(['product_id', 'created_at']);
            $table->index(['type', 'created_at']);
            $table->index(['reference_type', 'reference_id']);
            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
