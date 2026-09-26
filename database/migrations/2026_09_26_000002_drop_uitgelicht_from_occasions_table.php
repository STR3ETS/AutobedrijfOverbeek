<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Alle occasions uit het systeem komen op de homepage, "uitgelicht" is niet meer nodig
        Schema::table('occasions', function (Blueprint $table) {
            $table->dropColumn('uitgelicht');
        });
    }

    public function down(): void
    {
        Schema::table('occasions', function (Blueprint $table) {
            $table->boolean('uitgelicht')->default(false)->after('status');
        });
    }
};
