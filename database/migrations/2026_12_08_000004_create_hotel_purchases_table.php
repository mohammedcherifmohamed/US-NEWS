<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hotel_purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained('hotels')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->restrictOnDelete();
            $table->date('purchased_at');
            $table->unsignedInteger('quantity')->default(1);
            $table->timestamps();

            $table->index(['hotel_id', 'purchased_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hotel_purchases');
    }
};
