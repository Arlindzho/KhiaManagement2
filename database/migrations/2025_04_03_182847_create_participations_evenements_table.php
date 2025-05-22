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
        Schema::create('participations_evenements', function (Blueprint $table) {
            $table->foreignId('membres_id')->constrained()->onDelete('cascade');
            $table->foreignId('evenement_id')->constrained()->onDelete('cascade');
            $table->dateTime('date_inscription');
            $table->enum('statut', ['confirmé', 'en attente', 'annulé'])->default('en attente');
            $table->boolean('a_payé')->default(false);
            $table->primary(['membres_id', 'evenement_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('participations_evenements');
    }
};
