<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kontak', function (Blueprint $t) {
            $t->increments('id_kontak');
            $t->unsignedInteger('id_admin');
            $t->foreign('id_admin','fk_kontak_admin')->references('id_admin')->on('admin')->restrictOnDelete()->cascadeOnUpdate();
            $t->string('jenis',20);
            $t->string('label',50);
            $t->string('nilai',150);
            $t->integer('urutan')->default(1);
            $t->unique(['jenis','nilai'],'uq_kontak');
        });
        DB::statement("ALTER TABLE kontak ADD CONSTRAINT chk_kontak_jenis CHECK (jenis IN ('alamat','telepon','email','media_sosial'))");
        DB::statement("ALTER TABLE kontak ADD CONSTRAINT chk_kontak_urutan CHECK (urutan > 0)");
    }

    public function down(): void
    {
        Schema::dropIfExists('kontak');
    }
};
