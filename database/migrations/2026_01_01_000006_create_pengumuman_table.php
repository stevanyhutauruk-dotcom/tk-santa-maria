<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengumuman', function (Blueprint $t) {
            $t->increments('id_pengumuman');
            $t->unsignedInteger('id_admin');
            $t->foreign('id_admin','fk_pengumuman_admin')->references('id_admin')->on('admin')->restrictOnDelete()->cascadeOnUpdate();
            $t->string('judul',150);
            $t->text('isi');
            $t->string('file_lampiran');
            $t->integer('ukuran_file_kb');
            $t->date('tanggal_mulai');
            $t->date('tanggal_selesai');
        });
        DB::statement("ALTER TABLE pengumuman ADD CONSTRAINT chk_pengumuman_ukuran CHECK (ukuran_file_kb > 0)");
        DB::statement("ALTER TABLE pengumuman ADD CONSTRAINT chk_pengumuman_tanggal CHECK (tanggal_selesai >= tanggal_mulai)");
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumuman');
    }
};
