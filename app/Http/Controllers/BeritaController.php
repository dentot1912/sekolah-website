<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class BeritaController extends Controller
{
    //
    public function berita(Request $request)
    {
        $search = $request->input('search');

        $query = Berita::query()->where('category_berita', 'berita');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_berita', 'like', "%{$search}%")
                  ->orWhere('keterangan_berita', 'like', "%{$search}%");
            });
        }

        $beritas = $query->latest()->paginate(4);

        return view('admins.news.index', compact('beritas', 'search'));
    }

    // Index Pengumuman
    public function pengumuman(Request $request)
    {
        $search = $request->input('search');

        $query = Berita::query()->where('category_berita', 'pengumuman');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_berita', 'like', "%{$search}%")
                  ->orWhere('keterangan_berita', 'like', "%{$search}%");
            });
        }

        $beritas = $query->latest()->paginate(4);

        return view('admins.news.index', compact('beritas', 'search'));
    }

    // Index Utama
    public function utama(Request $request)
    {
        $search = $request->input('search');

        $query = Berita::query()->where('category_berita', 'utama');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_berita', 'like', "%{$search}%")
                  ->orWhere('keterangan_berita', 'like', "%{$search}%");
            });
        }

        $beritas = $query->latest()->paginate(4);

        return view('admins.news.index', compact('beritas', 'search'));
    }

    // Index Prestasi
    public function prestasi(Request $request)
    {
        $search = $request->input('search');

        $query = Berita::query()->where('category_berita', 'prestasi');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_berita', 'like', "%{$search}%")
                  ->orWhere('keterangan_berita', 'like', "%{$search}%");
            });
        }

        $beritas = $query->latest()->paginate(4);

        return view('admins.news.index', compact('beritas', 'search'));
    }
    public function create()
    {
        return view('admins.news.create');
    }
    public function edit($id)
    {
        $berita = Berita::findOrFail($id);
        return view('admins.news.edit', compact('berita'));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_berita' => 'required|string',
            'keterangan_berita' => 'required|string',
            'category_berita' => 'required|string',
            'gambar_berita' => 'nullable|array|max:10',
            'gambar_berita.*' => 'image|mimes:jpg,jpeg,png,gif,webp|max:9096',
        ]);

        $paths = [];
        if ($request->hasFile('gambar_berita')) {
            foreach ($request->file('gambar_berita') as $file) {
                $filename = time().'_'.$file->getClientOriginalName();
                $path = $file->storeAs('berita', $filename, 'public');
                $paths[] = $path;
            }
        }

        // Tentukan gambar utama
        $gambarUtamaIndex = $request->input('gambar_utama', 0); // default ke file pertama
        $validated['gambar_utama'] = $paths[$gambarUtamaIndex] ?? null;
        $validated['gambar_berita'] = json_encode($paths);

        Berita::create($validated);
        DB::table('last_activities')->insertOrIgnore([
            [
                'title' => $request->nama_berita,
                'keterangan' => $request->keterangan_berita,
                'admins' => Auth::user()->name,
                'icon' => 'fa-solid fa-newspaper',
                'category' => 'news',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Redirect sesuai category
        switch ($validated['category_berita']) {
            case 'berita':
                return redirect()->route('artikel')->with('success', 'Menambahkan berita sekolah');
            case 'pengumuman':
                return redirect()->route('pengumuman')->with('success', 'Menambahkan pengumuman sekolah');
            case 'utama':
                return redirect()->route('utama')->with('success', 'Menambahkan berita utama');
            case 'prestasi':
                return redirect()->route('prestasi')->with('success', 'Menambahkan prestasi sekolah');
            default:
                return redirect()->back()->with('success', 'Menambahkan berita');
        }
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'category_berita'   => 'required|string',
            'nama_berita'       => 'required|string',
            'keterangan_berita' => 'required|string',
            'gambar_berita.*'   => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:9096',
            'gambar_utama'      => 'nullable|integer',
            'hapus_gambar'      => 'nullable|string', // tambahan
        ]);

        $berita = Berita::findOrFail($id);

        // Ambil gambar lama
        $oldGambar = is_array($berita->gambar_berita) 
            ? $berita->gambar_berita 
            : json_decode($berita->gambar_berita, true) ?? [];

        // --- Hapus gambar lama jika ada yang dipilih hapus ---
        $hapusIndex = json_decode($request->input('hapus_gambar', '[]'), true);

        if (!empty($hapusIndex)) {
            foreach ($hapusIndex as $i) {
                if (isset($oldGambar[$i])) {
                    $path = $oldGambar[$i];
                    if (\Storage::disk('public')->exists($path)) {
                        \Storage::disk('public')->delete($path);
                    }
                    unset($oldGambar[$i]); // buang dari array
                }
            }
            $oldGambar = array_values($oldGambar); // reset index array
        }

        // --- Upload gambar baru ---
        if ($request->hasFile('gambar_berita')) {
            foreach ($request->file('gambar_berita') as $file) {
                $filename = time().'_'.$file->getClientOriginalName();
                $path = $file->storeAs('berita', $filename, 'public');
                $oldGambar[] = $path; // tambahin ke list
            }
        }

        // --- Tentukan gambar utama ---
        if (isset($validated['gambar_utama']) && isset($oldGambar[$validated['gambar_utama']])) {
            $validated['gambar_utama'] = $oldGambar[$validated['gambar_utama']];
        } else {
            // fallback ke pertama yang ada
            $validated['gambar_utama'] = $oldGambar[0] ?? null;
        }

        $validated['gambar_berita'] = $oldGambar;

        // Update DB
        $berita->update($validated);

        // Redirect sesuai kategori
        switch ($validated['category_berita']) {
            case 'berita':
                return redirect()->route('artikel')->with('success', 'Mengedit berita sekolah');
            case 'pengumuman':
                return redirect()->route('pengumuman')->with('success', 'Mengedit pengumuman sekolah');
            case 'utama':
                return redirect()->route('utama')->with('success', 'Mengedit berita utama');
            case 'prestasi':
                return redirect()->route('prestasi')->with('success', 'Mengedit prestasi sekolah');
            default:
                return redirect()->back()->with('success', 'Mengedit berita');
        }
    }

    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);
        $berita->delete();

        return response()->json([
            'success' => true,
            'message' => 'Berita berhasil dihapus'
        ]);
    }
}
