<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Contactgegevens en openingstijden die via het beheer aan te passen zijn
        Schema::create('instellingen', function (Blueprint $table) {
            $table->string('sleutel', 60)->primary();
            $table->json('waarde')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('instellingen');
    }
};
