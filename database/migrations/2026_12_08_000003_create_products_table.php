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
            $table->string('name');
            $table->string('reference')->unique();
            $table->text('description')->nullable();
            $table->unsignedInteger('available_quantity')->default(0);
            $table->string('warranty_info')->nullable();
            $table->string('maintenance_info')->nullable();
            $table->string('status', 20)->default('Actif'); // Actif, Inactif
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
