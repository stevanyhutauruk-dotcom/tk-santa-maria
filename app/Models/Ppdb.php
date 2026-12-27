<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ppdb extends Model
{
    protected $table = 'ppdb';
    protected $primaryKey = 'id_ppdb';
    public $timestamps = false;
    protected $fillable = [
        'id_admin', 'nama_gelombang', 'tahun_ajaran', 'tanggal_mulai',
        'tanggal_selesai', 'kuota', 'syarat', 'keterangan', 'file_brosur', 'status',
    ];
    protected $casts = ['tanggal_mulai' => 'date', 'tanggal_selesai' => 'date'];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_admin');
    }

    /** Status tampil: dibuka / akan_datang / ditutup (manual atau lewat tanggal). */
    public function statusTampil(): string
    {
        if ($this->status === 'ditutup' || today()->gt($this->tanggal_selesai)) {
            return 'ditutup';
        }

        return today()->lt($this->tanggal_mulai) ? 'akan_datang' : 'dibuka';
    }

    public function labelStatus(): string
    {
        return [
            'dibuka' => 'Pendaftaran Dibuka',
            'akan_datang' => 'Segera Dibuka',
            'ditutup' => 'Pendaftaran Ditutup',
        ][$this->statusTampil()];
    }
}
