<?php

namespace App\Http\Controllers\Admin;

use App\Models\Ppdb;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

/** CRUD Admin untuk modul bonus Informasi & Jadwal PPDB. */
class PpdbController extends CrudController
{
    protected string $model = Ppdb::class;
    protected string $judul = 'Data PPDB';
    protected string $route = 'ppdb';

    protected function fields(): array
    {
        return [
            'nama_gelombang' => ['label' => 'Nama Gelombang (mis. Gelombang 1)', 'type' => 'text'],
            'tahun_ajaran' => ['label' => 'Tahun Ajaran (mis. 2027/2028)', 'type' => 'text'],
            'tanggal_mulai' => ['label' => 'Tanggal Mulai Pendaftaran', 'type' => 'date'],
            'tanggal_selesai' => ['label' => 'Tanggal Selesai Pendaftaran', 'type' => 'date'],
            'kuota' => ['label' => 'Kuota Peserta Didik', 'type' => 'number'],
            'status' => ['label' => 'Status', 'type' => 'select', 'options' => ['dibuka' => 'Dibuka', 'ditutup' => 'Ditutup']],
            'syarat' => ['label' => 'Syarat Pendaftaran (satu syarat per baris)', 'type' => 'textarea'],
            'keterangan' => ['label' => 'Keterangan Tambahan (opsional)', 'type' => 'textarea'],
            'file_brosur' => ['label' => 'File Brosur/Formulir (opsional: PDF, Word, atau Excel)', 'type' => 'file'],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'nama_gelombang' => ['required', 'max:100',
                Rule::unique('ppdb')->where('tahun_ajaran', request('tahun_ajaran'))->ignore($item)],
            'tahun_ajaran' => ['required', 'max:20'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'kuota' => ['required', 'integer', 'min:0', 'max:1000000'],
            'status' => ['required', 'in:dibuka,ditutup'],
            'syarat' => ['required'],
            'keterangan' => ['nullable'],
            'file_brosur' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx', 'max:2048'],
        ];
    }

    protected function columns(): array
    {
        return [
            'Gelombang' => fn ($d) => $d->nama_gelombang,
            'Tahun Ajaran' => fn ($d) => $d->tahun_ajaran,
            'Jadwal' => fn ($d) => $d->tanggal_mulai->format('d-m-Y').' s.d. '.$d->tanggal_selesai->format('d-m-Y'),
            'Kuota' => fn ($d) => $d->kuota.' anak',
            'Status' => fn ($d) => $d->labelStatus(),
        ];
    }
}
