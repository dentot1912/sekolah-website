<?php

namespace App\Http\Controllers;

use App\Models\VisiMisi;
use Illuminate\Http\Request;

class VisiMisiController extends Controller
{
    //
    public function index(Request $request)
    {
        $search = $request->input('search');

        $visiMisi = VisiMisi::when($search, function($query, $search) {
            $query->where('visi', 'like', "%{$search}%")
                ->orWhere('misi', 'like', "%{$search}%");
        })->paginate(6);
        return view('admins.visi.index', compact('visiMisi'));
    }
    public function create()
    {
        return view('admins.visi.create');
    }
    public function edit($id)
    {
        $vm = VisiMisi::findOrFail($id);
        return view('admins.visi.edit', compact('vm'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'visi' => 'required|string',
            'misi' => 'required|string',
            'tujuan' => 'required|string',
        ]);
        
        VisiMisi::create($validated);
        return redirect()->route('visi')->with('success', 'Menambahkan visi dan misi sekolah');
    }
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'visi' => 'required|string',
            'misi' => 'required|string',
            'tujuan' => 'required|string',
        ]);

        $visiMisi = VisiMisi::findOrFail($id);
        $visiMisi->update($validated);

        return redirect()->route('visi')->with('success', 'Mengedit visi dan misi sekolah');
    }
    public function publish($id)
    {
        $vm = VisiMisi::findOrFail($id);
        VisiMisi::where('status', 'Published')->update(['status' => 'Private']);
        $vm->status = 'Published';
        $vm->save();

        return response()->json([
            'success' => true,
            'status' => $vm->status,
            'message' => 'Visi Misi berhasil dipublish'
        ]);
    }
    public function destroy($id)
    {
        $vm = VisiMisi::findOrFail($id);
        $vm->delete();

        return response()->json([
            'success' => true,
            'message' => 'Visi & Misi berhasil dihapus'
        ]);
    }
}
