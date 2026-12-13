<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();
            $table->string('number', 30)->unique();
            $table->foreignId('hotel_id')->constrained('hotels')->restrictOnDelete();
            $table->foreignId('product_id')->constrained('products')->restrictOnDelete();
            $table->unsignedInteger('quantity')->default(1);
            $table->date('planned_date');
            $table->foreignId('assigned_employee_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 30)->default('En attente');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['status', 'planned_date']);
            $table->index('assigned_employee_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};
