@extends('layouts.dashboard')
@section('title', 'Manajemen Akun')
@section('content')
<section class="workspace">
    <div class="workspace-head">
        <span class="eyebrow">ADMINISTRASI AKUN</span>
        <h1>Kelola pengguna.</h1>
    </div>

    <form class="surface" method="POST" action="{{ route('admin.users.save') }}">
        @csrf
        <h2>Tambah akun baru</h2>
        <div class="quick-grid">
            <label>Nama lengkap<input name="name" value="{{ old('name') }}" required></label>
            <label>Username<input name="username" value="{{ old('username') }}" required></label>
            <label>Peran
                <select name="role">
                    <option value="pengurus">Pengurus</option>
                    <option value="admin">Admin</option>
                    <option value="pembina">Pembina</option>
                </select>
            </label>
            <label>Jabatan<input name="jabatan" value="{{ old('jabatan') }}"></label>
        </div>
        <label>Password awal<input type="password" name="password" minlength="8" required></label>
        @error('password')<small class="error-text">{{ $message }}</small>@enderror
        <button class="primary-btn" type="submit">Tambah Akun</button>
    </form>

    <div class="surface" style="margin-top:16px">
        <h2>Daftar pengguna</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Nama</th><th>Username</th><th>Peran</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @foreach($users as $u)
                    <tr>
                        <td><b>{{ $u->name }}</b><br><small>{{ $u->jabatan ?: '-' }}</small></td>
                        <td>{{ $u->username }}</td>
                        <td>{{ ucfirst($u->role) }}</td>
                        <td><span class="pill {{ $u->is_active ? 'green' : 'red' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td>
                            <form method="POST" action="{{ route('admin.users.update', $u) }}" style="display:grid;grid-template-columns:repeat(2,minmax(100px,1fr));gap:6px">
                                @csrf @method('PATCH')
                                <input name="name" value="{{ $u->name }}" required>
                                <input name="username" value="{{ $u->username }}" required>
                                <select name="role">
                                    <option value="pengurus" @selected($u->role === 'pengurus')>Pengurus</option>
                                    <option value="pembina" @selected($u->role === 'pembina')>Pembina</option>
                                    <option value="admin" @selected($u->role === 'admin')>Admin</option>
                                </select>
                                <input name="jabatan" value="{{ $u->jabatan }}" placeholder="Jabatan">
                                <input type="password" name="password" minlength="8" placeholder="Password baru (opsional)">
                                <button class="soft-btn" type="submit">Edit</button>
                            </form>
                            @if($u->id !== Auth::id())
                                <form method="POST" action="{{ route('admin.users.toggle', $u) }}" style="display:inline">
                                    @csrf @method('PATCH')
                                    <button class="soft-btn" type="submit">{{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        {{ $users->links() }}
    </div>
</section>
@endsection
