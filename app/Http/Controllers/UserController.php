<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Agenda;
use App\Models\Berita;
use App\Models\Slider;
use App\Models\VisiMisi;
use Illuminate\Http\Request;
use App\Models\ProgramKeahlian;

class UserController extends Controller
{
    public function index()
    {
        $berita_utama = Berita::where('category_berita', 'utama')
                ->inRandomOrder()
                ->paginate(3);

        $berita_terbaru = Berita::orderBy('created_at', 'desc')->paginate(4);

        $slider = Slider::where('status', 'active')->paginate(8);
        $agenda = Agenda::where('tanggal_selesai', '>=', Carbon::today())->paginate(3);
        $program = ProgramKeahlian::all();

        return view('users.index', compact('slider', 'agenda', 'program', 'berita_utama', 'berita_terbaru'));
    }
    public function agenda_info($nama_kegiatan)
    {
        $excludeId = request('exclude_id');
        $beritaQuery = Berita::orderBy('created_at', 'desc');

        if ($excludeId) {
            $beritaQuery->where('id', '<>', $excludeId);
        }

        $berita = $beritaQuery->paginate(5);
        $agenda = Agenda::where('nama_kegiatan', $nama_kegiatan)->firstOrFail();
        $program = ProgramKeahlian::all();
        return view('users.agenda', compact('agenda', 'berita', 'program'));
    }
    public function berita_info($nama_berita)
    {
        $berita = Berita::where('nama_berita', $nama_berita)->firstOrFail();
    
        // Ambil semua gambar sebagai array
        $images = is_array($berita->gambar_berita) 
                ? $berita->gambar_berita 
                : json_decode($berita->gambar_berita, true) ?? [];
    
        // Tentukan gambar utama
        $gambarUtama = $berita->gambar_utama ?? ($images[0] ?? null);
    
        // Gambar lain (selain utama)
        $otherImages = array_filter($images, fn($img) => $img != $gambarUtama);
    
        // Berita terbaru, ambil gambar utama untuk setiap berita
        $terbaru = Berita::where('id', '<>', $berita->id)
            ->orderBy('created_at', 'desc')
            ->paginate(5)
            ->map(function($item) {
                $images = is_array($item->gambar_berita) ? $item->gambar_berita : json_decode($item->gambar_berita, true);
                $item->gambarUtama = $item->gambar_utama ?? ($images[0] ?? null);
                return $item;
            });
    
        $program = ProgramKeahlian::all();
    
        return view('users.berita', compact('berita', 'gambarUtama', 'otherImages', 'terbaru', 'program'));
    }
    public function viewBerita()
    {
        $search = request('q');
        $category = request('category');
    
        // Grid card atas (6 berita terbaru)
        $beritaUtama = Berita::when($category, function ($q) use ($category) {
                $q->where('category_berita', $category);
            })
            ->latest()
            ->take(3)
            ->get();
    
        // Ambil ID berita utama
        $beritaUtamaIds = $beritaUtama->pluck('id');
    
        // List berita bawah (exclude yang sudah tampil di atas)
        $beritaList = Berita::when($category, function ($q) use ($category) {
                $q->where('category_berita', $category);
            })
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('nama_berita', 'like', "%{$search}%")
                        ->orWhere('keterangan_berita', 'like', "%{$search}%");
                });
            })
            ->whereNotIn('id', $beritaUtamaIds) // ⬅️ exclude
            ->paginate(5);
    
        $program = ProgramKeahlian::all();
    
        return view('users.viewall', compact('program', 'beritaUtama', 'beritaList', 'category'));
    }
    public function viewAgenda()
    {
        $agenda = Agenda::paginate(10);
        $program = ProgramKeahlian::all();
        return view('users.viewagenda', compact('agenda', 'program'));
    }
    public function viewStruktur()
    {
        $program = ProgramKeahlian::all();
        return view('users.struktur', compact('program'));
    }
    public function viewLokasi()
    {
        $program = ProgramKeahlian::all();
        return view('users.lokasi', compact('program'));
    }
    public function viewSejarah()
    {
        $program = ProgramKeahlian::all();
        return view('users.sejarah', compact('program'));
    }
    public function viewAllSejarah()
    {
        $program = ProgramKeahlian::all();
        return view('users.view-sejarah', compact('program'));
    }
    public function viewVisiMisi()
    {
        $vm = VisiMisi::where('status', 'Published')->firstOrFail();
        $program = ProgramKeahlian::all();
        return view('users.visi-misi', compact('program', 'vm'));
    }
    public function viewProgram($nama_program)
    {
        $keahlian = ProgramKeahlian::where('nama_program', $nama_program)->firstOrFail();
        $program = ProgramKeahlian::all();
        return view('users.keahlian', compact('keahlian', 'program'));
    }
    public function viewSambutan()
    {
        $excludeId = request('exclude_id');
        $beritaQuery = Berita::orderBy('created_at', 'desc');

        if ($excludeId) {
            $beritaQuery->where('id', '<>', $excludeId);
        }

        $berita = $beritaQuery->paginate(5);
        $program = ProgramKeahlian::all();
        return view('users.sambutan', compact('berita', 'program'));
    }
}
