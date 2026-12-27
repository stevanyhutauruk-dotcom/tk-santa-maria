<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Modul bonus: Informasi & Jadwal PPDB (Penerimaan Peserta Didik Baru).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ppdb', function (Blueprint $t) {
            $t->increments('id_ppdb');
            $t->unsignedInteger('id_admin');
            $t->foreign('id_admin', 'fk_ppdb_admin')->references('id_admin')->on('admin')
                ->restrictOnDelete()->cascadeOnUpdate();
            $t->string('nama_gelombang', 100);
            $t->string('tahun_ajaran', 20);
            $t->date('tanggal_mulai');
            $t->date('tanggal_selesai');
            $t->integer('kuota')->default(0);
            $t->text('syarat');
            $t->text('keterangan')->nullable();
            $t->string('file_brosur')->nullable();
            $t->string('status', 10)->default('dibuka');
            $t->unique(['nama_gelombang', 'tahun_ajaran'], 'uq_ppdb_gelombang');
        });

        // CHECK constraint hanya untuk MySQL (sama seperti migration utama).
        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE ppdb ADD CONSTRAINT chk_ppdb_status CHECK (status IN ('dibuka','ditutup'))");
            DB::statement('ALTER TABLE ppdb ADD CONSTRAINT chk_ppdb_tanggal CHECK (tanggal_selesai >= tanggal_mulai)');
            DB::statement('ALTER TABLE ppdb ADD CONSTRAINT chk_ppdb_kuota CHECK (kuota >= 0)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ppdb');
    }
};
