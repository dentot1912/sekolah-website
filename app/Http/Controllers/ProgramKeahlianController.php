<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProgramKeahlian;

class ProgramKeahlianController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $program = ProgramKeahlian::when($search, function($query, $search) {
            $query->where('nama_program', 'like', "%{$search}%")
                ->orWhere('keterangan_program', 'like', "%{$search}%");
        })->paginate(4);
        return view('admins.program.index', compact('program'));
    }
    public function create()
    {
        return view('admins.program.create');
    }
    public function edit($id)
    {
        $program = ProgramKeahlian::findOrFail($id);
        return view('admins.program.edit', compact('program'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_program' => 'required|string',
            'keterangan_program' => 'required|string',
            'logo_program' => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:2048', // maksimal 2MB
        ]);

        // Upload image
        if ($request->hasFile('logo_program')) {
            $file = $request->file('logo_program');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('program', $filename, 'public');
            $validated['logo_program'] = $path;
        }

        ProgramKeahlian::create($validated);
        return redirect()->route('program')->with('success', 'Menambahkan program sekolah');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_program' => 'required|string',
            'keterangan_program' => 'required|string',
            'logo_program' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048', // nullable saat update
        ]);

        $program = ProgramKeahlian::findOrFail($id);

        // Upload image jika ada
        if ($request->hasFile('logo_program')) {
            // Hapus file lama jika ada
            if ($program->logo_program && \Storage::disk('public')->exists($program->logo_program)) {
                \Storage::disk('public')->delete($program->logo_program);
            }

            $file = $request->file('logo_program');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('program', $filename, 'public');
            $validated['logo_program'] = $path;
        } else {
            // Jika tidak upload baru, jangan ubah kolom logo_program
            unset($validated['logo_program']);
        }

        $program->update($validated);

        return redirect()->route('program')->with('success', 'Mengedit program keahlian sekolah');
    }
    public function destroy($id)
    {
        $program = ProgramKeahlian::findOrFail($id);
        $program->delete();

        return response()->json([
            'success' => true,
            'message' => 'Program Keahlian berhasil dihapus'
        ]);
    }
}
