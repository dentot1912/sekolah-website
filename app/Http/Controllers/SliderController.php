<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    //
    public function index()
    {
        $slider = Slider::paginate(4);
        return view('admins.slider.index', compact('slider'));
    }
    public function create()
    {
        return view('admins.slider.create');
    }
    public function edit($id)
    {
        $slide = Slider::findOrFail($id);
        return view('admins.slider.edit', compact('slide'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'status' => 'required|in:active,inactive',
            'judul' => 'required|string',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:9096', // maksimal 2MB
        ]);

        // Upload image
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('slider', $filename, 'public');
            $validated['gambar'] = $path;
        }

        Slider::create($validated);

        return redirect()->route('slider')->with('success', 'Menambahkan slider sekolah');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:active,inactive',
            'judul' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:9096', // nullable saat update
        ]);

        $slider = Slider::findOrFail($id);

        // Upload image jika ada
        if ($request->hasFile('gambar')) {
            // Hapus file lama jika ada
            if ($slider->gambar && \Storage::disk('public')->exists($slider->gambar)) {
                \Storage::disk('public')->delete($slider->gambar);
            }

            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('slider', $filename, 'public');
            $validated['gambar'] = $path;
        } else {
            // Jika tidak upload baru, jangan ubah kolom gambar
            unset($validated['gambar']);
        }

        $slider->update($validated);

        return redirect()->route('slider')->with('success', 'Mengedit slider sekolah');
    }
    public function publish($id)
    {
        $slide = Slider::findOrFail($id);

        if ($slide->status === 'active') {
            // Jika sudah Active, jadikan Inactive
            $slide->status = 'inactive';
            $slide->save();

            return response()->json([
                'success' => true,
                'status' => $slide->status,
                'message' => 'Slider berhasil dinonaktifkan'
            ]);
        } else {
            // Cek jumlah slider yang sudah Active
            $activeCount = Slider::where('status', 'active')->count();

            if ($activeCount >= 8) {
                return response()->json([
                    'success' => false,
                    'status' => $slide->status,
                    'message' => 'Maksimal 8 slider yang bisa aktif'
                ], 400); // kasih status error biar bisa ditangkap JS
            }

            // Publish slider yang dipilih
            $slide->status = 'active';
            $slide->save();

            return response()->json([
                'success' => true,
                'status' => $slide->status,
                'message' => 'Slider berhasil dipublish'
            ]);
        }
    }
    public function destroy($id)
    {
        $slide = Slider::findOrFail($id);
        $slide->delete();

        return response()->json([
            'success' => true,
            'message' => 'Slider berhasil dihapus'
        ]);
    }
}
