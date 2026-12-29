@extends('layouts.dashboard')
@section('title', 'Kategori Konten')
@section('content')
<section class="workspace">
    <div class="workspace-head">
        <span class="eyebrow">PENGATURAN SISTEM</span>
        <h1>Kategori konten.</h1>
    </div>

    <form class="surface" method="POST" action="{{ route('admin.categories.save') }}">
        @csrf
        <h2>Tambah kategori</h2>
        <label>Jenis
            <select name="jenis">
                <option value="aspirasi" @selected(old('jenis') === 'aspirasi')>Kategori Aspirasi</option>
                <option value="mading" @selected(old('jenis') === 'mading')>Kategori Mading</option>
            </select>
        </label>
        <label>Nama kategori
            <input name="nama" value="{{ old('nama') }}" required>
            @error('nama')<small class="error-text">{{ $message }}</small>@enderror
        </label>
        <button class="primary-btn" type="submit">Tambah Kategori</button>
    </form>

    <div class="surface" style="margin-top:16px">
        <h2>Daftar kategori</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Nama</th><th>Jenis</th><th>Aksi</th></tr></thead>
                <tbody>
                @foreach($categories as $c)
                    <tr>
                        <td>
                            <input form="cat-update-{{ $c->id }}" name="nama" value="{{ $c->nama }}" required>
                        </td>
                        <td>
                                <select form="cat-update-{{ $c->id }}" name="jenis">
                                    <option value="aspirasi" @selected($c->jenis === 'aspirasi')>Aspirasi</option>
                                    <option value="mading" @selected($c->jenis === 'mading')>Mading</option>
                                </select>
                        </td>
                        <td>
                            <form id="cat-update-{{ $c->id }}" method="POST" action="{{ route('admin.categories.update', $c->id) }}" style="display:inline">
                                @csrf @method('PATCH')
                                <button class="soft-btn" type="submit">Simpan</button>
                            </form>
                            <form method="POST" action="{{ route('admin.categories.delete', $c->id) }}" style="display:inline">
                                @csrf @method('DELETE')
                                <button class="danger-btn" type="submit" onclick="return confirm('Hapus kategori ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
