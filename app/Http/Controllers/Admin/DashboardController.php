<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalKereta;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'totalJadwal' => JadwalKereta::query()->count(),
            'totalStasiunAwal' => JadwalKereta::query()->distinct()->count('stasiun_awal'),
            'totalStasiunTujuan' => JadwalKereta::query()->distinct()->count('stasiun_tujuan'),
            'jadwalTerbaru' => JadwalKereta::query()->latest()->limit(5)->get(),
        ]);
    }
}
