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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sale_id')
                ->unique()
                ->constrained('sales')
                ->restrictOnDelete();

            $table->string('method'); //cash, qris

            $table->decimal('amount', 12, 2);

            $table->decimal('cash_received', 12, 2)
                ->nullable();

            $table->decimal('change_amount', 12, 2)
                ->default(0);

            $table->string('status')->default('pending'); //pending, paid, failed, cancelled

            $table->string('reference_number')->nullable();

            $table->timestamp('paid_at')->nullable();

            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index(['method', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
