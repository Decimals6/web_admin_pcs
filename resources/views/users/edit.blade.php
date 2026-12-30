@extends('layouts.admin')

@section('content')
<h3>Edit User</h3>

<form method="POST" action="{{ route('users.update', $user->id) }}">
    @csrf 
    @method('PUT')

    <div class="form-group">
        <label>Nama</label>
        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Password (kosongkan jika tidak diubah)</label>
        <input type="password" name="password" class="form-control">
    </div>

    <!-- Tambahan Status User -->
    <div class="form-group">
        <label>Role</label>
        @php
            $currentRole = old('role', $user->role);
            $defaultRoles = [
                'karyawan' => 'Karyawan',
                'training' => 'Training',
                'admin' => 'Admin',
                'staff' => 'Staff',
            ];
        @endphp
        <select name="role" class="form-control" required>
            @foreach($defaultRoles as $val => $label)
                <option value="{{ $val }}" {{ $currentRole === $val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
            @if($currentRole && !array_key_exists($currentRole, $defaultRoles))
                <option value="{{ $currentRole }}" selected>{{ ucfirst($currentRole) }}</option>
            @endif
        </select>
    </div>

    <div class="form-group">
        <label>Status Akun</label>
        <select name="is_active" class="form-control">
            <option value="1" {{ old('is_active', $user->is_active) ? 'selected' : '' }}>Aktif</option>
            <option value="0" {{ !old('is_active', $user->is_active) ? 'selected' : '' }}>Nonaktif</option>
        </select>
    </div>

    <div class="form-group">
        <label>Status Training</label>
        <select name="is_training" class="form-control">
            <option value="0" {{ !old('is_training', $user->is_training) ? 'selected' : '' }}>Bukan Training (Premi Hadir)</option>
            <option value="1" {{ old('is_training', $user->is_training) ? 'selected' : '' }}>Training (Gaji Harian)</option>
        </select>
    </div>

    <button class="btn btn-primary">Update</button>
</form>
@endsection