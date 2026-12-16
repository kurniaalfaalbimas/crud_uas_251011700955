<div class="row g-4">
    <div class="col-lg-7">
        <label class="form-label" for="nama_kereta">Nama kereta <span class="required-mark">Wajib</span></label>
        <input class="form-control @error('nama_kereta') is-invalid @enderror" id="nama_kereta" name="nama_kereta" value="{{ old('nama_kereta', $jadwalKereta->nama_kereta ?? '') }}" maxlength="255" required>
        @error('nama_kereta')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-lg-5">
        <label class="form-label" for="gambar">Gambar kereta @unless (isset($jadwalKereta))<span class="required-mark">Wajib</span>@else<small class="text-secondary">(boleh dikosongkan jika tidak diganti)</small>@endunless</label>
        <input class="form-control @error('gambar') is-invalid @enderror" id="gambar" name="gambar" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" @unless (isset($jadwalKereta))required @endunless>
        <div class="form-text">Format JPG, JPEG, PNG, atau WEBP. Ukuran maksimal 2 MB.</div>
        @error('gambar')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        <img id="previewGambar" class="image-preview mt-3 {{ isset($jadwalKereta) ? '' : 'd-none' }}" src="{{ isset($jadwalKereta) ? Storage::disk('public')->url($jadwalKereta->gambar) : '' }}" alt="Preview gambar kereta">
    </div>
    <div class="col-md-6">
        <label class="form-label" for="stasiun_awal">Stasiun awal <span class="required-mark">Wajib</span></label>
        <input class="form-control @error('stasiun_awal') is-invalid @enderror" id="stasiun_awal" name="stasiun_awal" value="{{ old('stasiun_awal', $jadwalKereta->stasiun_awal ?? '') }}" maxlength="255" required>
        @error('stasiun_awal')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="stasiun_tujuan">Stasiun tujuan <span class="required-mark">Wajib</span></label>
        <input class="form-control @error('stasiun_tujuan') is-invalid @enderror" id="stasiun_tujuan" name="stasiun_tujuan" value="{{ old('stasiun_tujuan', $jadwalKereta->stasiun_tujuan ?? '') }}" maxlength="255" required>
        @error('stasiun_tujuan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="waktu_keberangkatan">Waktu keberangkatan <span class="required-mark">Wajib</span></label>
        <input class="form-control @error('waktu_keberangkatan') is-invalid @enderror" id="waktu_keberangkatan" name="waktu_keberangkatan" type="time" value="{{ old('waktu_keberangkatan', isset($jadwalKereta) ? substr($jadwalKereta->waktu_keberangkatan, 0, 5) : '') }}" required>
        @error('waktu_keberangkatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="waktu_kedatangan">Waktu kedatangan <span class="required-mark">Wajib</span></label>
        <input class="form-control @error('waktu_kedatangan') is-invalid @enderror" id="waktu_kedatangan" name="waktu_kedatangan" type="time" value="{{ old('waktu_kedatangan', isset($jadwalKereta) ? substr($jadwalKereta->waktu_kedatangan, 0, 5) : '') }}" required>
        @error('waktu_kedatangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
<div class="form-actions mt-4"><a href="{{ route('admin.jadwal-kereta.index') }}" class="btn btn-light-admin">Batal</a><button class="btn btn-ocean" type="submit"><i class="bi bi-check2 me-2"></i>{{ isset($jadwalKereta) ? 'Simpan perubahan' : 'Simpan jadwal' }}</button></div>

@push('scripts')
    <script>
        document.getElementById('gambar').addEventListener('change', function (event) {
            const preview = document.getElementById('previewGambar');
            const file = event.target.files[0];

            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.classList.remove('d-none');
            }
        });
    </script>
@endpush
