<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->unsignedInteger('hari_terlambat')->default(0)->after('waktu_pengembalian');
            $table->unsignedInteger('denda')->default(0)->after('hari_terlambat');
        });
    }

    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->dropColumn(['hari_terlambat', 'denda']);
        });
    }
};