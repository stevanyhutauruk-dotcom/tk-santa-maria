<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kegiatan', function (Blueprint $t) {
            $t->increments('id_kegiatan');
            $t->unsignedInteger('id_admin');
            $t->foreign('id_admin','fk_kegiatan_admin')->references('id_admin')->on('admin')->restrictOnDelete()->cascadeOnUpdate();
            $t->string('nama_kegiatan',150);
            $t->text('deskripsi')->nullable();
            $t->date('tanggal_kegiatan');
            $t->string('lokasi',100)->default('TK Santa Maria Tarutung');
            $t->unique(['nama_kegiatan','tanggal_kegiatan'],'uq_kegiatan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kegiatan');
    }
};
