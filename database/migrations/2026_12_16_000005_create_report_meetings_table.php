<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_meetings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('field_report_id')->constrained('field_reports')->cascadeOnDelete();
            $table->foreignId('client_id')->constrained('clients')->cascadeOnDelete();
            $table->dateTime('meeting_at');
            $table->text('details')->nullable();
            $table->text('notes')->nullable();
            $table->decimal('total_income', 12, 2)->default(0);
            $table->timestamps();

            $table->index(['field_report_id', 'meeting_at']);
            $table->index('client_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_meetings');
    }
};
