<div class="row g-4">
    <div class="col-md-6">
        <label class="form-label" for="name">Nama <span class="required-mark">Wajib</span></label>
        <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name ?? '') }}" maxlength="255" autocomplete="name" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="username">Username <span class="required-mark">Wajib</span></label>
        <input class="form-control @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username', $user->username ?? '') }}" maxlength="255" autocomplete="username" required>
        @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="email">Email <span class="required-mark">Wajib</span></label>
        <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email', $user->email ?? '') }}" maxlength="255" autocomplete="email" required>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="role">Peran <span class="required-mark">Wajib</span></label>
        <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
            <option value="user" @selected(old('role', $user->role ?? 'user') === 'user')>User</option>
            <option value="admin" @selected(old('role', $user->role ?? 'user') === 'admin')>Admin</option>
        </select>
        <div class="form-text">Admin dapat masuk ke panel admin. User tidak dapat membuka panel admin.</div>
        @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="password">Kata sandi @unless (isset($user))<span class="required-mark">Wajib</span>@else<small class="text-secondary">(kosongkan jika tidak diubah)</small>@endunless</label>
        <input class="form-control @error('password') is-invalid @enderror" id="password" name="password" type="password" minlength="8" autocomplete="new-password" @unless (isset($user)) required @endunless>
        <div class="form-text">Minimal 8 karakter.</div>
        @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="password_confirmation">Ulangi kata sandi @unless (isset($user))<span class="required-mark">Wajib</span>@else<small class="text-secondary">(isi jika mengganti kata sandi)</small>@endunless</label>
        <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password" @unless (isset($user)) required @endunless>
    </div>
</div>

<div class="form-actions mt-4">
    <a href="{{ route('admin.users.index') }}" class="btn btn-light-admin">Batal</a>
    <button class="btn btn-ocean" type="submit"><i class="bi bi-check2 me-2" aria-hidden="true"></i>{{ isset($user) ? 'Simpan perubahan' : 'Simpan user' }}</button>
</div>
