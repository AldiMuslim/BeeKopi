<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('produks', 'hpp')) {
            Schema::table('produks', function (Blueprint $table) {
                $table->dropColumn('hpp');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasColumn('produks', 'hpp')) {
            Schema::table('produks', function (Blueprint $table) {
                $table->decimal('hpp', 12, 2)->default(0)->after('harga_jual');
            });
        }
    }
};
