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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('order_number')->unique();
            $table->decimal('total_price', 15, 2);
            $table->decimal('shipping_cost', 15, 2)->default(0);
            $table->text('shipping_address')->nullable();
            $table->string('shipping_city')->nullable(); // For future RajaOngkir integration
            $table->string('status')->default('pending'); // pending, paid, shipping, completed, cancelled
            $table->string('payment_method')->nullable();
            $table->string('payment_token')->nullable(); // Simulasi token payment gateway
            $table->string('shipping_code')->nullable(); // Nomor Resi
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
