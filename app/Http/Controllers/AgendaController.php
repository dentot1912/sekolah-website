<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    //
    public function index(Request $request)
    {
        $search = $request->input('search');

        $agenda = Agenda::when($search, function($query, $search) {
            $query->where('nama_kegiatan', 'like', "%{$search}%")
                ->orWhere('deskripsi', 'like', "%{$search}%");
        })->paginate(4);
        return view('admins.agenda.index', compact('agenda'));
    }
    public function create()
    {
        return view('admins.agenda.create');
    }
    public function edit($id)
    {
        $agenda = Agenda::findOrFail($id);
        return view('admins.agenda.edit', compact('agenda'));
    }
    
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'nama_kegiatan'   => 'required|string|max:255',
            'deskripsi'       => 'required|string',
            'tanggal_mulai'   => 'required|date|after_or_equal:' . date('Y-m-d'),
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'waktu_mulai'     => 'required',
            'waktu_selesai'   => 'required',
            'tempat'          => 'required|string|max:255',
            'penyelenggara'   => 'required|string|max:255',
            'peserta'         => 'nullable|string|max:255',
            'url'             => 'nullable|string',
            'poster'          => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ]);

        // Upload poster jika ada
        if ($request->hasFile('poster')) {
            $file = $request->file('poster');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('agenda', $filename, 'public');
            $validated['poster'] = $path;
        }

        // Simpan data baru
        Agenda::create($validated);

        return redirect()->route('agenda')->with('success', 'Agenda berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        // Validasi input
        $validated = $request->validate([
            'nama_kegiatan'   => 'required|string|max:255',
            'deskripsi'       => 'required|string',
            'tanggal_mulai'   => 'required|date|after_or_equal:' . date('Y-m-d'),
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'waktu_mulai'     => 'required',
            'waktu_selesai'   => 'required',
            'tempat'          => 'required|string|max:255',
            'penyelenggara'   => 'required|string|max:255',
            'peserta'         => 'nullable|string|max:255',
            'url'             => 'nullable|string',
            'poster'          => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ]);

        $agenda = Agenda::findOrFail($id);

        // Upload poster jika ada
        if ($request->hasFile('poster')) {
            // Hapus file lama jika ada
            if ($agenda->poster && \Storage::disk('public')->exists($agenda->poster)) {
                \Storage::disk('public')->delete($agenda->poster);
            }

            $file = $request->file('poster');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('agenda', $filename, 'public');
            $validated['poster'] = $path;
        } else {
            // Jika tidak upload baru, jangan ubah kolom poster
            unset($validated['poster']);
        }

        // Update agenda
        $agenda->update($validated);

        return redirect()->route('agenda')->with('success', 'Agenda berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $agenda = Agenda::findOrFail($id);
        $agenda->delete();

        return response()->json([
            'success' => true,
            'message' => 'Agenda berhasil dihapus'
        ]);
    }
}
