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
        Schema::create('sales', function (Blueprint $table) {
            $table->id();

            $table->uuid('idempotency_key')->unique();

            $table->string('invoice_number', 30)->unique();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->decimal('subtotal', 12, 2);
            $table->decimal('total', 12, 2);

            $table->string('status')->default('completed'); //completed, cancelled

            $table->text('notes')->nullable();

            $table->timestamp('sold_at');

            $table->timestamps();

            $table->index('sold_at');
            $table->index(['user_id', 'sold_at']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
