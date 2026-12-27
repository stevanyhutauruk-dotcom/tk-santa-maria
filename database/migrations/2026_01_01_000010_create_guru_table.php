<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guru', function (Blueprint $t) {
            $t->increments('id_guru');
            $t->string('kode_guru',10)->unique('uq_guru_kode');
            $t->string('nama_guru',100);
            $t->string('jabatan',50)->default('Guru Kelas');
            $t->date('tanggal_masuk');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guru');
    }
};
