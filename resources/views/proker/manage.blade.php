@extends('layouts.dashboard')
@section('title','Kelola Program Kerja')
@section('content')
<section class="workspace">
    <div class="workspace-head"><span class="eyebrow">MANAJEMEN PROGRAM</span><h1>Program kerja DPS.</h1></div>
    <form class="surface" method="POST" enctype="multipart/form-data" action="{{ route('proker.save') }}">
        @csrf
        <h2>Tambah program kerja</h2>
        <label>Nama program<input name="nama" value="{{ old('nama') }}" required></label>
        @error('nama')<small class="error-text">{{ $message }}</small>@enderror
        <label>Latar belakang<textarea name="latar_belakang">{{ old('latar_belakang') }}</textarea></label>
        <label>Tujuan<textarea name="tujuan">{{ old('tujuan') }}</textarea></label>
        <label>Deskripsi publik<textarea name="deskripsi" rows="4">{{ old('deskripsi') }}</textarea></label>
        <label>Dokumentasi<input type="file" name="dokumentasi" accept="image/png,image/jpeg,image/webp"></label>
        <div class="quick-grid">
            <label>Tanggal mulai<input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}"></label>
            <label>Tanggal selesai<input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}"></label>
        </div>
        @error('tanggal_selesai')<small class="error-text">{{ $message }}</small>@enderror
        <label>Anggaran internal (Rp)<input type="number" name="anggaran" value="{{ old('anggaran') }}" min="0"></label>
        <label>Evaluasi internal<textarea name="evaluasi">{{ old('evaluasi') }}</textarea></label>
        <label><input type="checkbox" name="is_published" value="1"> Publikasikan profil program</label>
        <button class="primary-btn" type="submit">Simpan Program Kerja</button>
    </form>
    <div class="surface" style="margin-top:16px">
        <h2>Daftar program</h2>
        @foreach($prokers as $p)
            <article class="data-row">
                <div class="data-main"><b>{{ $p->nama }}</b><small>{{ $p->is_published ? 'Publik' : 'Internal' }} · Anggaran: {{ $p->anggaran ? 'Rp '.number_format($p->anggaran,0,',','.') : '—' }}</small></div>
                <div>
                    <form method="POST" action="{{ route('proker.toggle', $p) }}" style="display:inline">@csrf @method('PATCH')<button class="soft-btn" type="submit">{{ $p->is_published ? 'Jadikan Draft' : 'Publikasikan' }}</button></form>
                    <form method="POST" action="{{ route('proker.destroy', $p) }}" style="display:inline">@csrf @method('DELETE')<button class="danger-btn" type="submit" onclick="return confirm('Hapus program kerja?')">Hapus</button></form>
                </div>
            </article>
        @endforeach
        {{ $prokers->links() }}
    </div>
</section>
@endsection
