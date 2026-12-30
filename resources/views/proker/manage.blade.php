@extends('layouts.dashboard')
@section('title','Kelola Program Kerja')
@section('content')
<section class="workspace">
    <div class="workspace-head"><span class="eyebrow">MANAJEMEN PROGRAM</span><h1>Program kerja DPS.</h1><p class="muted">Tambah, edit, dan atur publikasi program kerja.</p></div>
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
        @forelse($prokers as $p)
            <article class="data-row" style="display:block;margin:14px 0;padding:18px">
                <div style="display:flex;gap:16px;align-items:flex-start;flex-wrap:wrap">
                    @if($p->dokumentasi_url)
                        <img src="{{ $p->dokumentasi_url }}" alt="Dokumentasi {{ $p->nama }}" style="width:150px;height:110px;object-fit:cover;border-radius:12px">
                    @endif
                    <div class="data-main"><b>{{ $p->nama }}</b><small>{{ $p->is_published ? 'Publik' : 'Internal' }} · Anggaran: {{ $p->anggaran ? 'Rp '.number_format($p->anggaran,0,',','.') : '—' }}</small><small>{{ $p->tanggal_mulai?->format('d M Y') ?? 'Tanggal belum ditentukan' }} @if($p->tanggal_selesai) – {{ $p->tanggal_selesai->format('d M Y') }} @endif</small></div>
                </div>
                <details style="margin-top:14px"><summary class="soft-btn" style="display:inline-block;cursor:pointer">Edit Program</summary>
                    <form method="POST" enctype="multipart/form-data" action="{{ route('proker.update',$p) }}" style="margin-top:14px">
                        @csrf @method('PUT')
                        <label>Nama program<input name="nama" value="{{ $p->nama }}" required></label>
                        <label>Latar belakang<textarea name="latar_belakang">{{ $p->latar_belakang }}</textarea></label>
                        <label>Tujuan<textarea name="tujuan">{{ $p->tujuan }}</textarea></label>
                        <label>Deskripsi publik<textarea name="deskripsi">{{ $p->deskripsi }}</textarea></label>
                        <label>Ganti dokumentasi<input type="file" name="dokumentasi" accept="image/png,image/jpeg,image/webp"></label>
                        <div class="quick-grid"><label>Tanggal mulai<input type="date" name="tanggal_mulai" value="{{ $p->tanggal_mulai?->format('Y-m-d') }}"></label><label>Tanggal selesai<input type="date" name="tanggal_selesai" value="{{ $p->tanggal_selesai?->format('Y-m-d') }}"></label></div>
                        <label>Anggaran internal (Rp)<input type="number" name="anggaran" value="{{ $p->anggaran }}" min="0"></label>
                        <label>Evaluasi internal<textarea name="evaluasi">{{ $p->evaluasi }}</textarea></label>
                        <label><input type="checkbox" name="is_published" value="1" @checked($p->is_published)> Publikasikan</label>
                        <button class="primary-btn" type="submit">Simpan Perubahan</button>
                    </form>
                </details>
                <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:12px">
                    <form method="POST" action="{{ route('proker.toggle', $p) }}">@csrf @method('PATCH')<button class="soft-btn" type="submit">{{ $p->is_published ? 'Jadikan Draft' : 'Publikasikan' }}</button></form>
                    <form method="POST" action="{{ route('proker.destroy', $p) }}">@csrf @method('DELETE')<button class="danger-btn" type="submit" onclick="return confirm('Hapus program kerja?')">Hapus</button></form>
                </div>
            </article>
        @empty
            <p class="muted">Belum ada program kerja.</p>
        @endforelse
        {{ $prokers->links() }}
    </div>
</section>
@endsection
