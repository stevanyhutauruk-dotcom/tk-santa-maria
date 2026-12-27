<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori_berita', function (Blueprint $t) {
            $t->increments('id_kategori');
            $t->string('nama_kategori',50)->unique('uq_kategori_nama');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kategori_berita');
    }
};
