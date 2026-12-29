<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('midtrans_snap_token')->nullable();
            $table->text('midtrans_redirect_url')->nullable();
            $table->string('midtrans_transaction_id')->nullable()->index();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['midtrans_transaction_id']);
            $table->dropColumn(['midtrans_snap_token', 'midtrans_redirect_url', 'midtrans_transaction_id']);
        });
    }
};
