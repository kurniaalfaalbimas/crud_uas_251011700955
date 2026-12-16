<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\JadwalKeretaController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Models\JadwalKereta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request) {
    $jadwalQuery = JadwalKereta::query();

    if ($request->filled('asal')) {
        $jadwalQuery->where('stasiun_awal', $request->query('asal'));
    }

    if ($request->filled('tujuan')) {
        $jadwalQuery->where('stasiun_tujuan', $request->query('tujuan'));
    }

    return view('home', [
        'schedules' => $jadwalQuery->latest()->get(),
        'stasiunAwal' => JadwalKereta::query()->select('stasiun_awal')->distinct()->orderBy('stasiun_awal')->pluck('stasiun_awal'),
        'stasiunTujuan' => JadwalKereta::query()->select('stasiun_tujuan')->distinct()->orderBy('stasiun_tujuan')->pluck('stasiun_tujuan'),
        'asalTerpilih' => $request->query('asal'),
        'tujuanTerpilih' => $request->query('tujuan'),
    ]);
})->name('home');

Route::get('/jadwal-image/{path}', function (string $path) {
    $disk = Storage::disk('public');

    if ($disk->exists($path)) {
        return $disk->response($path);
    }

    $legacyImagePrefix = 'jadwal-kereta/';
    $fileName = basename($path);

    if (str_starts_with($path, $legacyImagePrefix) && $path === $legacyImagePrefix.$fileName) {
        $legacyImagePath = public_path('images/'.$path);

        if (is_file($legacyImagePath)) {
            return response()->file($legacyImagePath);
        }

        return response()->file(public_path('images/kereta-api.jpeg'));
    }

    abort(404);
})->where('path', '.*')->name('jadwal-image');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AdminLoginController::class, 'create'])->name('login');
    Route::post('/login', [AdminLoginController::class, 'store'])->middleware('throttle:5,1')->name('login.store');

    Route::middleware('admin.auth')->group(function (): void {
        Route::post('/logout', [AdminLoginController::class, 'destroy'])->name('logout');
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::get('/laporan/jadwal-kereta.pdf', [LaporanController::class, 'jadwalKereta'])->name('laporan.jadwal-kereta');
        Route::resource('users', UserController::class)->names('users');
        Route::resource('jadwal-kereta', JadwalKeretaController::class)
            ->parameters(['jadwal-kereta' => 'jadwalKereta'])
            ->names('jadwal-kereta');
    });
});
