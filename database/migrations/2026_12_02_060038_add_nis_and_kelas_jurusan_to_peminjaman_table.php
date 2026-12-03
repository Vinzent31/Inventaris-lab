<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
public function up(): void
{
    Schema::table('peminjaman', function (Blueprint $table) {
        $table->string('nis', 30)->nullable();
        $table->string('kelas_jurusan', 80)->nullable();
    });
}

public function down(): void
{
    Schema::table('peminjaman', function (Blueprint $table) {
        $table->dropColumn(['nis', 'kelas_jurusan']);
    });
}

};
