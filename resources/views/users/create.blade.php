@extends('layouts.admin')

@section('content')
<h3>Tambah User</h3>

<form method="POST" action="{{ route('users.store') }}">
    @csrf

    <div class="form-group">
        <label>Nama</label>
        <input type="text" name="name" class="form-control">
    </div>

    <div class="form-group">
        <label>Role</label>
        <select name="role" class="form-control" required>
            <option value="karyawan" {{ old('role', 'karyawan') === 'karyawan' ? 'selected' : '' }}>Karyawan</option>
            <option value="training" {{ old('role') === 'training' ? 'selected' : '' }}>Training</option>
            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="staff" {{ old('role') === 'staff' ? 'selected' : '' }}>Staff</option>
        </select>
    </div>

    <div class="form-group">
        <label>Status Training</label>
        <select name="is_training" class="form-control">
            <option value="0" {{ old('is_training', '0') == '0' ? 'selected' : '' }}>Bukan Training (Premi Hadir)</option>
            <option value="1" {{ old('is_training') == '1' ? 'selected' : '' }}>Training (Gaji Harian)</option>
        </select>
    </div>


    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control">
    </div>

    <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" class="form-control">
    </div>

    <button class="btn btn-success">Simpan</button>
</form>
@endsection
