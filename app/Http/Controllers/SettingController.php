<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::where('role', 'user')->paginate(5);
        $admin = User::where('role', 'admin')->paginate(5);
        return view('admins.menu.settings', compact('users', 'admin'));
    }

    public function profile()
    {
        return view('admins.menu.profile');
    }

    public function setAdmin(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'jabatan' => 'required|string'
        ]);

        // cari user
        $user = User::where('name', $validated['name'])->first();

        // kalau ga ketemu, balikin error
        if (!$user) {
            return redirect()->route('settings')->with('error', 'User tidak ditemukan!');
        }

        // update kalau ketemu
        $user->update([
            'jabatan' => $validated['jabatan'],
            'role' => 'admin'
        ]);

        return redirect()->route('settings')->with('success', 'Menambahkan administrator baru!');
    }

    public function generalManagement(Request $request)
    {
        $validated = $request->validate([
            'school' => 'required|string',
            'address' => 'required|string',
            'students' => 'required|integer',
            'sejarah' => 'required|string'
        ]);

        School::where('id', 1)->update([
            'school' => $validated['school'],
            'address' => $validated['address'],
            'students' => $validated['students'],
            'sejarah' => $validated['sejarah']
        ]);

        return redirect()->route('settings')->with('success', 'Mengatur general baru!');
    }

    public function appearanceSave(Request $request)
    {
        $validated = $request->validate([
            'color' => 'required|string'
        ]);

        School::where('id', 1)->update([
            'color' => $validated['color']
        ]);

        return redirect()->route('settings')->with('success', 'Mengatur appearance baru!');
    }

    public function profileSave(Request $request)
    {
        $user = Auth::user();
        if($request->has('reset_default'))
        {
            $user->update([
                'profile' => null,
                'phone' => null,
                'alamat' => null,
                'bio' => null,
            ]);
            return back()->with('success', 'Profile reset default!');
        }

        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|string',
            'phone' => 'required|string',
            'alamat' => 'required|string',
            'bio' => 'required|string',
        ]);

        DB::table('users')
            ->where('id', Auth::id())
            ->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'alamat' => $validated['alamat'],
                'bio' => $validated['bio'],
                'updated_at' => now(),
            ]);

        return redirect()->route('profile')->with('success', 'Mengatur profile baru!'); 
    }

    public function photoUpdate(Request $request)
    {
        
        $request->validate([
            'profile' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);
        
        if ($request->hasFile('profile')) {
            // Hapus file lama jika ada
            if (Auth::user()->profile && \Storage::disk('public')->exists(Auth::user()->profile)) {
                \Storage::disk('public')->delete(Auth::user()->profile);
            }
            
            $file = $request->file('profile');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('profile', $filename, 'public');
            $validated['profile'] = $path;
        } else {
            // Jika tidak upload baru, jangan ubah kolom profile
            unset($validated['profile']);
        }

        $user = Auth::user();
        
        // Update database
        $user->update([
            'profile' => $validated['profile'],
        ]);

        return back()->with('success', 'Photo profile updated!');
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}
