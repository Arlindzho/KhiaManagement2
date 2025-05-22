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
        Schema::table('membres', function (Blueprint $table) {
            $table->index('club_id', 'idx_membres_club');
        });
        
        Schema::table('cotisations', function (Blueprint $table) {
            $table->index('membres_id', 'idx_cotisations_membres');
            $table->index('statut', 'idx_cotisations_statut');
        });
        
        Schema::table('activites', function (Blueprint $table) {
            $table->index('club_id', 'idx_activites_club');
        });
        
        Schema::table('evenements', function (Blueprint $table) {
            $table->index('club_id', 'idx_evenements_club');
            $table->index('date_debut', 'idx_evenements_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tables', function (Blueprint $table) {
            //
        });
    }
};
