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
        Schema::create('deliveries', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('order_id')->unique()->constrained('orders')->cascadeOnDelete();
            $table->foreignId('delivery_partner_id')->constrained('users')->cascadeOnDelete();
            $table->bigInteger('delivery_fee_kobo');
            $table->bigInteger('partner_earnings_kobo');
            $table->bigInteger('platform_commission_kobo');
            $table->enum('status', ['assigned', 'picked_up', 'delivered', 'failed'])->default('assigned');
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};
