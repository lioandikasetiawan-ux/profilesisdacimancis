<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\News;
use App\Models\Landing;
use App\Models\Video;
use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SearchController extends Controller
{
   public function index(Request $request)
    {
        $socials = Landing::all();
        $query = $request->input('q');

        if (!$query) {
            return redirect()->back();
        }

       $menus = [
            // --- PROFIL ---
            ['title' => 'Visi, Misi Dan Fungsi', 'url' => route('guest.visimisi'), 'keywords' => 'visi misi fungsi profil tugas balai'],
            ['title' => 'Struktur Organisasi', 'url' => route('guest.strukturorganisasi'), 'keywords' => 'struktur organisasi pimpinan pejabat struktur'],
            ['title' => 'Peta Wilayah Kerja', 'url' => route('guest.petawilayahkerja'), 'keywords' => 'peta wilayah kerja map koordinat cirebon'],

            // --- PUBLIKASI ---
            ['title' => 'Berita Balai', 'url' => route('guest.beritabalai'), 'keywords' => 'berita balai pengumuman kegiatan terkini rilis'],
            ['title' => 'Arboretum', 'url' => route('guest.arboretum'), 'keywords' => 'arboretum taman pohon edukasi konservasi lingkungan'],
            ['title' => 'Galeri Foto Dokumentasi', 'url' => route('guest.galerifoto'), 'keywords' => 'foto galeri gambar dokumentasi infrastruktur'],
            ['title' => 'Galeri Video YouTube', 'url' => route('guest.galerivideo'), 'keywords' => 'video youtube dokumentasi audio visual'],

            // --- LAYANAN & SOP ---
            ['title' => 'SOP Permohonan Data & Informasi', 'url' => route('user.layanan.prosedurpelayanan') . '#permohonan', 'keywords' => 'sop data informasi teknis wilayah sungai'],
            ['title' => 'Permohonan Informasi (PPID)', 'url' => route('user.layanan.permohonaninformasi'), 'keywords' => 'ppid surat permohonan informasi online'],
            ['title' => 'Daftar Informasi Publik (DIP)', 'url' => route('user.layanan.daftarinformasi'), 'keywords' => 'dip download file dokumen publik'],
            ['title' => 'Pengajuan Rekomtek (Perizinan SDA)', 'url' => 'https://perizinansda.pu.go.id/', 'keywords' => 'rekomtek izin perizinan sda pengusahaan air'],
            ['title' => 'Survey Kepuasan Masyarakat (SKM)', 'url' => route('user.layanan.survey'), 'keywords' => 'survey saran indeks kepuasan skm masukan'],

            // --- PENGADUAN ---
            ['title' => 'Pengaduan SPAN-LAPOR', 'url' => 'https://lapor.go.id/', 'keywords' => 'pengaduan lapor aspirasi keluhan masyarakat'],
            ['title' => 'Whistleblowing System (WIS-PU)', 'url' => 'https://wispu.pu.go.id/', 'keywords' => 'pengaduan wis pu korupsi pungli whistleblowing'],
            ['title' => 'E-PPID Kementerian PUPR', 'url' => 'https://eppid.pu.go.id/', 'keywords' => 'ppid kementerian pupr pusat informasi'],
        ];

        $fiturResults = collect($menus)->filter(function ($menu) use ($query) {
            return Str::contains(strtolower($menu['title']), strtolower($query)) ||
                   Str::contains(strtolower($menu['keywords']), strtolower($query));
        })->map(function ($menu) {
            return [
                'title' => $menu['title'],
                'url'   => $menu['url'],
                'type'  => 'Fitur & SOP',
                'desc'  => 'Halaman prosedur resmi dan informasi layanan BBWS Cimanuk Cisanggarung.'
            ];
        });

        // 2. Pencarian Berita
        $berita = News::where('title', 'LIKE', "%{$query}%")
            ->orWhere('content', 'LIKE', "%{$query}%")
            ->get()
            ->map(function ($item) {
                return [
                    'title' => $item->title,
                    'url'   => route('guest.news.detail', $item->id),
                    'type'  => 'Berita',
                    'desc'  => strip_tags(Str::limit($item->content, 150))
                ];
            });

        // 3. Pencarian Galeri/Infrastruktur
        $infrastruktur = Gallery::where('title', 'LIKE', "%{$query}%")
            ->get()
            ->map(function ($item) {
                return [
                    'title' => $item->title,
                    'url'   => route('guest.galerifoto') . '?open=' . $item->id,
                    'type'  => 'Galeri Foto',
                    'desc'  => 'Kategori: ' . $item->category . ' - Klik untuk melihat dokumentasi.'
                ];
            });

        // Gabungkan semua hasil
        $results = $fiturResults->concat($berita)->concat($infrastruktur);

        return view('layout.search-results', compact('results', 'query', 'socials'));
    }
}
