<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_meeting_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_meeting_id')->constrained('report_meetings')->cascadeOnDelete();
            $table->string('type', 30)->default('proforma'); // proforma, facture, autre
            $table->string('file_path');
            $table->string('original_name');
            $table->string('mime_type', 100);
            $table->unsignedInteger('file_size');
            $table->timestamps();

            $table->index(['report_meeting_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_meeting_attachments');
    }
};
