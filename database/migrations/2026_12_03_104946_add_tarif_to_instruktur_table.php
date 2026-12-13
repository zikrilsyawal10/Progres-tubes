<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('instruktur', function (Blueprint $table) {
            $table->unsignedInteger('tarif_per_jam')->default(0)->after('cabang_olahraga');
        });
    }

    public function down(): void
    {
        Schema::table('instruktur', function (Blueprint $table) {
            $table->dropColumn('tarif_per_jam');
        });
    }
};