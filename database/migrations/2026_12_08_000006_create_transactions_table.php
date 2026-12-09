<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable()->unique();
            $table->foreignId('buyer_id')->constrained();
            $table->foreignId('product_id')->constrained();
            $table->unsignedInteger('quantity_kg');
            $table->unsignedInteger('price_per_kg');
            $table->unsignedBigInteger('total');
            $table->string('payment_method');
            $table->string('payment_status')->default('menunggu');
            $table->string('payment_code')->nullable();
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};