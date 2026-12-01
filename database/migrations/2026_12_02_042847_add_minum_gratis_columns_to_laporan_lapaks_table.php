<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporan_lapaks', function (Blueprint $table) {
            $table->integer('minum_gratis_orang')->default(0)->after('jatah_minum_cup');
            $table->text('minum_gratis_penerima')->nullable()->after('minum_gratis_orang');
            $table->text('minum_gratis_items')->nullable()->after('minum_gratis_penerima');
        });
    }

    public function down(): void
    {
        Schema::table('laporan_lapaks', function (Blueprint $table) {
            $table->dropColumn(['minum_gratis_orang', 'minum_gratis_penerima', 'minum_gratis_items']);
        });
    }
};
