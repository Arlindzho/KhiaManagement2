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
    Schema::create('clubs', function (Blueprint $table) {
        $table->id();
        $table->string('nom', 100);
        $table->text('adresse')->nullable();
        $table->string('telephone', 20)->nullable();
        $table->string('email', 100)->nullable();
        $table->string('site_web', 255)->nullable();
        $table->date('date_creation')->nullable();
        $table->text('description')->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clubs');
    }


};
