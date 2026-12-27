<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelas', function (Blueprint $t) {
            $t->increments('id_kelas');
            $t->string('nama_kelas',50)->unique('uq_kelas_nama');
            $t->char('kelompok',1);
            $t->integer('kapasitas')->default(20);
            $t->unsignedInteger('id_wali_kelas')->nullable();
            $t->foreign('id_wali_kelas','fk_kelas_guru')->references('id_guru')->on('guru')->nullOnDelete()->cascadeOnUpdate();
        });
        DB::statement("ALTER TABLE kelas ADD CONSTRAINT chk_kelas_kelompok CHECK (kelompok IN ('A','B'))");
        DB::statement("ALTER TABLE kelas ADD CONSTRAINT chk_kelas_kapasitas CHECK (kapasitas BETWEEN 5 AND 30)");
    }

    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};
