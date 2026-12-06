<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fisher_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('category')->default('ikan laut');
            $table->unsignedInteger('price_per_kg');
            $table->unsignedInteger('stock_kg');
            $table->date('catch_date');
            $table->text('description')->nullable();
            $table->string('photo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
