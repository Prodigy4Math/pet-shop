<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();
            $table->string('order_number', 30)->unique();
            $table->enum('status', [
                'pending',
                'paid',
                'processing',
                'shipped',
                'completed',
                'cancelled',
            ])->default('pending');
            $table->decimal('subtotal', 12, 2);
            $table->decimal('shipping_cost', 12, 2)->default(0);
            $table->decimal('total', 12, 2);

            // Data penerima (snapshot saat checkout)
            $table->string('recipient_name');
            $table->string('recipient_phone', 20);
            $table->text('shipping_address');
            $table->string('city', 100)->nullable();
            $table->string('postal_code', 10)->nullable();

            // Pembayaran
            $table->string('payment_method', 50)->nullable(); // transfer, cod, dll.
            $table->string('payment_proof')->nullable();      // path bukti transfer
            $table->timestamp('paid_at')->nullable();

            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index(['user_id', 'status']);
            $table->index('created_at'); // untuk laporan per periode
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
