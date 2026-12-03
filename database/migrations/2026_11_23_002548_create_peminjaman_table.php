
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjaman', function (Blueprint $table) {

            // Primary key
            $table->increments('id_peminjaman');

            // Identitas peminjam
            $table->string('nama_peminjam', 100);
            $table->string('nis', 30)->nullable();
            $table->string('kelas_jurusan', 80)->nullable();

            // Relasi barang inventaris
            $table->unsignedInteger('id_barang')->nullable();

            // Jumlah barang yang dipinjam
            $table->integer('jumlah_barang')->default(1);

            // Status peminjaman
            $table->string('status_peminjaman', 30)
                  ->default('dipinjam');

            // Waktu peminjaman dan pengembalian
            $table->dateTime('waktu_peminjaman');
            $table->dateTime('waktu_pengembalian')->nullable();

            // Informasi keterlambatan dan denda
            $table->integer('hari_terlambat')->default(0);
            $table->decimal('denda', 12, 2)->default(0);

            // Keterangan peminjaman
            $table->text('keterangan')->nullable();

            // Foreign key ke tabel barang
            $table->foreign('id_barang')
                  ->references('id_barang')
                  ->on('barang')
                  ->cascadeOnDelete()
                  ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
