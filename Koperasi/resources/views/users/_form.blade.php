@php
    $isEdit = isset($user) && $user->exists;
@endphp

<div class="form-group">
    <label for="name">Nama</label>
    <input type="text"
           name="name"
           id="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $user->name ?? '') }}"
           required>
    @error('name')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label for="email">Email</label>
    <input type="email"
           name="email"
           id="email"
           class="form-control @error('email') is-invalid @enderror"
           value="{{ old('email', $user->email ?? '') }}"
           required>
    @error('email')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label for="password">
        Password
        @if($isEdit)
            <small class="text-muted">(kosongkan jika tidak diubah)</small>
        @endif
    </label>
    <input type="password"
           name="password"
           id="password"
           class="form-control @error('password') is-invalid @enderror"
           @if(!$isEdit) required @endif>
    @error('password')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label for="password_confirmation">Konfirmasi Password</label>
    <input type="password"
           name="password_confirmation"
           id="password_confirmation"
           class="form-control"
           @if(!$isEdit) required @endif>
</div>

<div class="form-group">
    <label for="role">Role</label>
    <select name="role"
            id="role"
            class="form-control @error('role') is-invalid @enderror"
            required>
        @foreach(['admin' => 'Admin', 'pengurus' => 'Pengurus', 'user' => 'User'] as $value => $label)
            <option value="{{ $value }}"
                @selected(old('role', $user->role ?? 'user') === $value)>
                {{ $label }}
            </option>
        @endforeach
    </select>
    @error('role')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label for="is_active">Status Akun</label>
    <select name="is_active" id="is_active" class="form-control">
        <option value="1" @selected((string) old('is_active', $user->is_active ?? 1) === '1')>Aktif</option>
        <option value="0" @selected((string) old('is_active', $user->is_active ?? 1) === '0')>Nonaktif</option>
    </select>
</div>