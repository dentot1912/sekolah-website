<?php

use Carbon\Carbon;
use App\Models\Agenda;
use App\Models\Berita;
use App\Models\School;
use App\Models\Slider;
use App\Models\VisiMisi;
use App\Models\LastActivity;
use App\Models\ProgramKeahlian;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Request;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\VisiMisiController;
use App\Http\Controllers\ProgramKeahlianController;

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', function () {
        $currentMonth = Berita::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();

        // Hitung berita bulan lalu
        $lastMonth = Berita::whereMonth('created_at', Carbon::now()->subMonth()->month)
            ->whereYear('created_at', Carbon::now()->subMonth()->year)
            ->count();

        // Hitung persentase
        $percentage = 0;
        if ($lastMonth > 0) {
            $percentage = (($currentMonth - $lastMonth) / $lastMonth) * 100;
        }

        $berita = Berita::count();
        $program = ProgramKeahlian::count();
        $agenda = Agenda::paginate(2);
        $last = LastActivity::paginate(3);
        return view('dashboard', compact('agenda', 'percentage', 'berita', 'program', 'last'));
    })->name('dashboard');

    // Berita
    Route::get('/berita/artikel', [BeritaController::class, 'berita'])->name('artikel');
    Route::get('/berita/pengumuman', [BeritaController::class, 'pengumuman'])->name('pengumuman');
    Route::get('/berita/prestasi', [BeritaController::class, 'prestasi'])->name('prestasi');
    Route::get('/berita/utama', [BeritaController::class, 'utama'])->name('utama');
    Route::get('/berita/create', [BeritaController::class, 'create'])->name('beritaCreate');
    Route::post('/berita/store', [BeritaController::class, 'store'])->name('beritaStore');
    Route::get('/berita/edit/{id}', [BeritaController::class, 'edit'])->name('beritaEdit');
    Route::put('/berita/update/{id}', [BeritaController::class, 'update'])->name('beritaUpdate');
    Route::delete('/berita/{id}', [BeritaController::class, 'destroy'])->name('beritaDestroy');

    // VisiMisi
    Route::get('/visimisi', [VisiMisiController::class, 'index'])->name('visi');
    Route::post('/visimisi/{id}/publish', [VisiMisiController::class, 'publish'])->name('visimisi.publish');
    Route::post('/visi-misi/store', [VisiMisiController::class, 'store'])->name('visiStore');
    Route::get('/visimisi/create', [VisiMisiController::class, 'create'])->name('visiCreate');
    Route::get('/visimisi/edit/{id}', [VisiMisiController::class, 'edit'])->name('visiEdit');
    Route::put('/visimisi/update/{id}', [VisiMisiController::class, 'update'])->name('visiUpdate');
    Route::delete('/visimisi/{id}', [VisiMisiController::class, 'destroy'])->name('visiDestroy');
    
    // Slider
    Route::get('/slider', [SliderController::class, 'index'])->name('slider');
    Route::post('/slider/{id}/publish', [SliderController::class, 'publish'])->name('slider.publish');
    Route::post('/slider/store', [SliderController::class, 'store'])->name('sliderStore');
    Route::get('/slider/create', [SliderController::class, 'create'])->name('sliderCreate');
    Route::get('/slider/edit/{id}', [SliderController::class, 'edit'])->name('sliderEdit');
    Route::put('/slider/update/{id}', [SliderController::class, 'update'])->name('sliderUpdate');
    Route::delete('/slider/{id}', [SliderController::class, 'destroy'])->name('sliderDestroy');

    // Program
    Route::get('/program', [ProgramKeahlianController::class, 'index'])->name('program');
    Route::post('/program/{id}/publish', [ProgramKeahlianController::class, 'publish'])->name('program.publish');
    Route::post('/program/store', [ProgramKeahlianController::class, 'store'])->name('programStore');
    Route::get('/program/create', [ProgramKeahlianController::class, 'create'])->name('programCreate');
    Route::get('/program/edit/{id}', [ProgramKeahlianController::class, 'edit'])->name('programEdit');
    Route::put('/program/update/{id}', [ProgramKeahlianController::class, 'update'])->name('programUpdate');
    Route::delete('/program/{id}', [ProgramKeahlianController::class, 'destroy'])->name('programDestroy');

    // Agenda
    Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda');
    Route::post('/agenda/store', [AgendaController::class, 'store'])->name('agendaStore');
    Route::get('/agenda/create', [AgendaController::class, 'create'])->name('agendaCreate');
    Route::get('/agenda/edit/{id}', [AgendaController::class, 'edit'])->name('agendaEdit');
    Route::put('/agenda/update/{id}', [AgendaController::class, 'update'])->name('agendaUpdate');
    Route::delete('/agenda/{id}', [AgendaController::class, 'destroy'])->name('agendaDestroy');

    // Menu Admin
    Route::get('/settings', [SettingController::class, 'index'])->name('settings');
    Route::post('/settings/setadmin', [SettingController::class, 'setAdmin'])->name('storeAdmin');
    Route::post('/settings/savegeneral', [SettingController::class, 'generalManagement'])->name('generalSave');
    Route::post('/settings/saveappearance', [SettingController::class, 'appearanceSave'])->name('appearanceSave');
    
    // Profile
    Route::get('/profile', [SettingController::class, 'profile'])->name('profile');
    Route::post('/profile/update', [SettingController::class, 'profileSave'])->name('profileSave');
    Route::put('/profile/photo', [SettingController::class, 'photoUpdate'])->name('photoUpdate');
});

Route::middleware(['user'])->group(function () {

    // User Page
    Route::get('/', [UserController::class, 'index'])->name('users.index');

    // User Open Agenda
    Route::get('/agenda/info/{nama_kegiatan}', [UserController::class, 'agenda_info'])->name('users.agenda');

    // User Open Berita
    Route::get('/berita/{nama_berita}', [UserController::class, 'berita_info'])->name('users.berita');

    // User Open View All
    Route::get('/viewberita', [UserController::class, 'viewBerita'])->name('users.viewall');

    // User Open View Agenda
    Route::get('/viewagenda', [UserController::class, 'viewAgenda'])->name('users.viewagenda');

    // User Open View Struktur
    Route::get('/struktur-organisasi', [UserController::class, 'viewStruktur'])->name('users.struktur');

    // User Open View Lokasi
    Route::get('/lokasi-sekolah', [UserController::class, 'viewLokasi'])->name('users.lokasi');
    Route::get('/sejarah-sekolah', [UserController::class, 'viewSejarah'])->name('users.sejarah');
    Route::get('/sejarah', [UserController::class, 'viewAllSejarah'])->name('users.view-sejarah');

    // User Open Visi Misi
    Route::get('/visi-misi', [UserController::class, 'viewVisiMisi'])->name('users.visi-misi');

    // Jurusan
    Route::get('/program-keahlian/{nama_program}', [UserController::class, 'viewProgram'])->name('users.keahlian');

    // User Open Sambutan
    Route::get('/sambutan-kepala-sekolah', [UserController::class, 'viewSambutan'])->name('users.sambutan');
});

require __DIR__.'/auth.php';
