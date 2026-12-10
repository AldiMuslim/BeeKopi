<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporan_lapaks', function (Blueprint $table) {
            $table->text('rusak_per_produk')->nullable()->after('stok_rusak_cup');
        });
    }

    public function down(): void
    {
        Schema::table('laporan_lapaks', function (Blueprint $table) {
            $table->dropColumn('rusak_per_produk');
        });
    }
};
