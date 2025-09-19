@csrf
<div class="form-group">
    <label for="name">Nama</label>
    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name ?? '') }}" required>
    @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
</div>
<div class="form-group">
    <label for="email">Email</label>
    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email ?? '') }}" required>
    @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
</div>
<div class="form-group">
    <label for="role">Peran</label>
    <select name="role" id="role" class="form-control @error('role') is-invalid @enderror" required>
        @foreach ($roles as $value => $label)
            <option value="{{ $value }}" {{ old('role', $user->role ?? '') === $value ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>
    @error('role')<span class="invalid-feedback">{{ $message }}</span>@enderror
</div>
<div class="form-group">
    <label for="password">Password {{ isset($user) ? '(kosongkan jika tidak diubah)' : '' }}</label>
    <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" {{ isset($user) ? '' : 'required' }}>
    @error('password')<span class="invalid-feedback">{{ $message }}</span>@enderror
</div>
<div class="form-group">
    <label for="password_confirmation">Konfirmasi Password</label>
    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" {{ isset($user) ? '' : 'required' }}>
</div>
<div class="form-group">
    <label for="signature_file">Tanda Tangan (opsional)</label>
    <input type="file" name="signature_file" id="signature_file" class="form-control-file @error('signature_file') is-invalid @enderror">
    @error('signature_file')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
    @if (!empty($user?->signature_path))
        <p class="mt-2">Tanda tangan saat ini: <a href="{{ Storage::url($user->signature_path) }}" target="_blank">Lihat</a></p>
    @endif
</div>
