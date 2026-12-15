<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJadwalKeretaRequest;
use App\Http\Requests\UpdateJadwalKeretaRequest;
use App\Models\JadwalKereta;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class JadwalKeretaController extends Controller
{
    public function index(): View
    {
        return view('admin.jadwal-kereta.index', [
            'jadwalKereta' => JadwalKereta::query()->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.jadwal-kereta.create');
    }

    public function store(StoreJadwalKeretaRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['gambar'] = $request->file('gambar')->store('jadwal-kereta', 'public');

        JadwalKereta::query()->create($data);

        return redirect()->route('admin.jadwal-kereta.index')
            ->with('success', 'Jadwal kereta berhasil ditambahkan.');
    }

    public function show(JadwalKereta $jadwalKereta): View
    {
        return view('admin.jadwal-kereta.show', compact('jadwalKereta'));
    }

    public function edit(JadwalKereta $jadwalKereta): View
    {
        return view('admin.jadwal-kereta.edit', compact('jadwalKereta'));
    }

    public function update(UpdateJadwalKeretaRequest $request, JadwalKereta $jadwalKereta): RedirectResponse
    {
        $data = $request->validated();
        $oldImage = $jadwalKereta->gambar;

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('jadwal-kereta', 'public');
        } else {
            unset($data['gambar']);
        }

        $jadwalKereta->update($data);

        if (isset($data['gambar']) && $oldImage !== $jadwalKereta->gambar) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('admin.jadwal-kereta.index')
            ->with('success', 'Jadwal kereta berhasil diperbarui.');
    }

    public function destroy(JadwalKereta $jadwalKereta): RedirectResponse
    {
        $imagePath = $jadwalKereta->gambar;
        $jadwalKereta->delete();
        Storage::disk('public')->delete($imagePath);

        return redirect()->route('admin.jadwal-kereta.index')
            ->with('success', 'Jadwal kereta berhasil dihapus.');
    }
}
