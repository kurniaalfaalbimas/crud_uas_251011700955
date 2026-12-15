<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalKereta;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\Response;

class LaporanController extends Controller
{
    public function jadwalKereta(): Response
    {
        $jadwalKereta = JadwalKereta::query()->orderBy('id')->get();

        return Pdf::loadView('admin.laporan.jadwal-kereta', compact('jadwalKereta'))
            ->setPaper('a4', 'landscape')
            ->download('laporan-jadwal-kereta.pdf');
    }
}
