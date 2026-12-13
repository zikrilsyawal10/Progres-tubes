<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('instruktur_id')->nullable()->after('court_id')
                ->constrained('instruktur')->nullOnDelete();
            $table->unsignedInteger('biaya_instruktur')->default(0)->after('jam_selesai');
            $table->unsignedInteger('diskon')->default(0)->after('biaya_instruktur');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('instruktur_id');
            $table->dropColumn(['biaya_instruktur', 'diskon']);
        });
    }
};