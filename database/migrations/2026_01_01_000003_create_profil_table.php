<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profil', function (Blueprint $t) {
            $t->increments('id_profil');
            $t->unsignedInteger('id_admin');
            $t->foreign('id_admin','fk_profil_admin')->references('id_admin')->on('admin')->restrictOnDelete()->cascadeOnUpdate();
            $t->string('jenis',20)->default('profil');
            $t->string('judul',150)->unique('uq_profil_judul');
            $t->text('isi');
            $t->string('gambar')->nullable();
        });
        DB::statement("ALTER TABLE profil ADD CONSTRAINT chk_profil_jenis CHECK (jenis IN ('profil','sejarah','visi_misi','struktur','tugas','lainnya'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('profil');
    }
};
