<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Guru;
use App\Models\Kegiatan;
use App\Models\Kelas;
use App\Models\Kontak;
use App\Models\Pengumuman;
use App\Models\Ppdb;
use App\Models\Profil;
use App\Models\Sekolah;
use Illuminate\Http\Request;

/** Fungsi View Informasi untuk Guest. */
class GuestController extends Controller
{
    public function beranda()
    {
        return view('guest.beranda', [
            'berita' => Berita::with('kategori')->where('status', 'terbit')->latest('tanggal_terbit')->take(3)->get(),
            'pengumuman' => Pengumuman::whereDate('tanggal_mulai', '<=', today())
                ->whereDate('tanggal_selesai', '>=', today())->latest('tanggal_mulai')->take(5)->get(),
            // Data tambahan untuk hero, statistik, sambutan, dan mini galeri.
            'sekolah' => Sekolah::first(),
            'profilUtama' => Profil::where('jenis', 'profil')->orderBy('id_profil')->first(),
            'galeriPreview' => Galeri::with('kegiatan')->latest('id_galeri')->take(8)->get(),
        ]);
    }

    public function sekolah()
    {
        return view('guest.sekolah', ['s' => Sekolah::first()]);
    }

    public function profil()
    {
        return view('guest.profil', [
            'profil' => Profil::orderBy('id_profil')->get(),
            'sekolah' => Sekolah::first(),
            'guru' => Guru::orderBy('kode_guru')->get(),
        ]);
    }

    public function berita(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        return view('guest.berita', [
            'berita' => Berita::with('kategori')->where('status', 'terbit')
                ->when($q !== '', fn ($query) => $query->where(
                    fn ($sub) => $sub->where('judul', 'like', "%{$q}%")->orWhere('isi', 'like', "%{$q}%")
                ))
                ->latest('tanggal_terbit')->paginate(6)->withQueryString(),
            'q' => $q,
        ]);
    }

    public function detailBerita(int $id)
    {
        $berita = Berita::with('kategori')->where('status', 'terbit')->findOrFail($id);
        $berita->increment('jumlah_dibaca');

        return view('guest.berita-detail', [
            'berita' => $berita,
            'beritaLain' => Berita::where('status', 'terbit')->where('id_berita', '!=', $id)
                ->latest('tanggal_terbit')->take(4)->get(),
        ]);
    }

    public function pengumuman()
    {
        return view('guest.pengumuman', ['pengumuman' => Pengumuman::latest('tanggal_mulai')->paginate(10)]);
    }

    public function galeri()
    {
        return view('guest.galeri', [
            'kegiatan' => Kegiatan::with('foto')->has('foto')->latest('tanggal_kegiatan')->get(),
        ]);
    }

    public function guru()
    {
        return view('guest.guru', [
            'guru' => Guru::orderBy('kode_guru')->get(),
            'kelas' => Kelas::with('wali')->orderBy('kelompok')->orderBy('nama_kelas')->get(),
        ]);
    }

    public function ppdb()
    {
        return view('guest.ppdb', [
            'ppdb' => Ppdb::orderBy('tahun_ajaran')->orderBy('tanggal_mulai')->get(),
            'sekolah' => Sekolah::first(),
        ]);
    }

    public function kontak()
    {
        return view('guest.kontak', [
            'kontak' => Kontak::orderBy('urutan')->get(),
            'sekolah' => Sekolah::first(),
        ]);
    }
}
