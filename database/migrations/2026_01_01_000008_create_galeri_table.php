<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('galeri', function (Blueprint $t) {
            $t->increments('id_galeri');
            $t->unsignedInteger('id_kegiatan');
            $t->foreign('id_kegiatan','fk_galeri_kegiatan')->references('id_kegiatan')->on('kegiatan')->cascadeOnDelete()->cascadeOnUpdate();
            $t->string('gambar');
            $t->string('keterangan',200)->default('-');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('galeri');
    }
};
