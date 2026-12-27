<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sekolah', function (Blueprint $t) {
            $t->increments('id_sekolah');
            $t->unsignedInteger('id_admin');
            $t->foreign('id_admin','fk_sekolah_admin')->references('id_admin')->on('admin')->restrictOnDelete()->cascadeOnUpdate();
            $t->char('npsn',8)->unique('uq_sekolah_npsn');
            $t->string('nama_sekolah',100);
            $t->string('status',10)->default('Swasta');
            $t->string('alamat');
            $t->string('sk_pendirian',60)->nullable();
            $t->date('tanggal_pendirian')->nullable();
            $t->string('sk_operasional',60)->nullable();
            $t->date('tanggal_operasional')->nullable();
            $t->string('akreditasi',5)->default('Belum');
            $t->string('sk_akreditasi',80)->nullable();
            $t->date('tanggal_akreditasi')->nullable();
            $t->string('kepala_sekolah',100);
            $t->string('telepon',20)->nullable();
            foreach (['siswa_laki','siswa_perempuan','jumlah_rombel','jumlah_guru','luas_tanah_m2','jumlah_perpustakaan','daya_listrik_watt'] as $kolom) {
                $t->integer($kolom)->default(0);
            }
            $t->string('sumber_data');
        });
        DB::statement("ALTER TABLE sekolah ADD CONSTRAINT chk_sekolah_status CHECK (status IN ('Negeri','Swasta'))");
        DB::statement("ALTER TABLE sekolah ADD CONSTRAINT chk_sekolah_akreditasi CHECK (akreditasi IN ('A','B','C','Belum'))");
        DB::statement("ALTER TABLE sekolah ADD CONSTRAINT chk_sekolah_jumlah CHECK (siswa_laki >= 0 AND siswa_perempuan >= 0 AND jumlah_rombel >= 0 AND jumlah_guru >= 0)");
    }

    public function down(): void
    {
        Schema::dropIfExists('sekolah');
    }
};
