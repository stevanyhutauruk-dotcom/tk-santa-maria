<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('berita', function (Blueprint $t) {
            $t->increments('id_berita');
            $t->unsignedInteger('id_kategori');
            $t->unsignedInteger('id_admin');
            $t->foreign('id_admin','fk_berita_admin')->references('id_admin')->on('admin')->restrictOnDelete()->cascadeOnUpdate();
            $t->foreign('id_kategori','fk_berita_kategori')->references('id_kategori')->on('kategori_berita')->restrictOnDelete()->cascadeOnUpdate();
            $t->string('judul',150);
            $t->text('isi');
            $t->string('gambar');
            $t->date('tanggal_terbit');
            $t->string('status',10)->default('terbit');
            $t->integer('jumlah_dibaca')->default(0);
        });
        DB::statement("ALTER TABLE berita ADD CONSTRAINT chk_berita_status CHECK (status IN ('draf','terbit'))");
        DB::statement("ALTER TABLE berita ADD CONSTRAINT chk_berita_dibaca CHECK (jumlah_dibaca >= 0)");
    }

    public function down(): void
    {
        Schema::dropIfExists('berita');
    }
};
