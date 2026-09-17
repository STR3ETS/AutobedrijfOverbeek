<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('occasions', function (Blueprint $table) {
            $table->id();
            $table->string('kenteken', 8)->nullable()->unique();
            $table->string('status', 20)->default('concept')->index();
            $table->boolean('uitgelicht')->default(false);

            // Voertuig
            $table->string('merk');
            $table->string('model');
            $table->string('uitvoering')->nullable();
            $table->unsignedSmallInteger('bouwjaar')->nullable();
            $table->date('datum_eerste_toelating')->nullable();
            $table->string('brandstof', 40)->nullable();
            $table->string('transmissie', 40)->nullable();
            $table->string('carrosserie', 60)->nullable();
            $table->string('kleur', 40)->nullable();
            $table->unsignedTinyInteger('aantal_deuren')->nullable();
            $table->unsignedTinyInteger('aantal_zitplaatsen')->nullable();
            $table->unsignedSmallInteger('vermogen_kw')->nullable();
            $table->unsignedSmallInteger('cilinderinhoud')->nullable();
            $table->unsignedTinyInteger('aantal_cilinders')->nullable();
            $table->unsignedSmallInteger('gewicht')->nullable();
            $table->unsignedSmallInteger('trekgewicht_geremd')->nullable();
            $table->string('energielabel', 2)->nullable();
            $table->date('apk_tot')->nullable();

            // Verkoop
            $table->unsignedInteger('kilometerstand')->nullable();
            $table->unsignedInteger('prijs')->nullable();
            $table->text('omschrijving')->nullable();
            $table->text('opties')->nullable();

            $table->json('rdw_data')->nullable();
            $table->timestamp('gepubliceerd_op')->nullable();
            $table->timestamp('verkocht_op')->nullable();
            $table->timestamps();
        });

        Schema::create('occasion_fotos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('occasion_id')->nullable()->constrained()->cascadeOnDelete();
            // Foto's die al geüpload zijn terwijl de occasion nog niet is opgeslagen
            $table->uuid('upload_token')->nullable()->index();
            $table->string('pad');
            $table->string('thumb_pad');
            $table->unsignedSmallInteger('volgorde')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('occasion_fotos');
        Schema::dropIfExists('occasions');
    }
};
