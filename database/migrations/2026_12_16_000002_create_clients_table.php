<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('client_type', 30)->default('Hôtel'); // Hôtel, Entreprise, Autre
            $table->string('city');
            $table->string('address')->nullable();
            $table->unsignedTinyInteger('stars')->nullable(); // Nombre d'étoiles
            $table->unsignedInteger('rooms_count')->nullable(); // Nombre de chambres
            $table->boolean('has_pool')->default(false); // Piscine
            $table->boolean('has_restaurant')->default(false); // Restaurant
            $table->boolean('has_event_hall')->default(false); // Salle des fêtes
            $table->string('contact_name')->nullable(); // Qui a contacté
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();
            $table->foreignId('assigned_agent_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 20)->default('Actif'); // Actif, Inactif, Potentiel
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['status', 'city']);
            $table->index('client_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
