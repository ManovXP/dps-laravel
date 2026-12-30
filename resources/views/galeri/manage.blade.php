@extends('layouts.dashboard')
@section('title','Kelola Galeri')
@section('crumb','Kelola Galeri')
@section('content')
<div class="page-heading"><div><span class="eyebrow">DOKUMENTASI KEGIATAN</span><h1>Kelola Galeri</h1><p>Unggah dan kelola dokumentasi kegiatan DPS untuk ditampilkan pada halaman publik.</p></div></div>
<div class="content-grid">
  <section class="surface">
    <div class="surface-head"><div><h2>Dokumentasi Tersimpan</h2><p>{{ $galeris->total() }} dokumentasi tersedia</p></div></div>
    @forelse($galeris as $g)
      <div class="data-row">
        <div class="data-main"><b>{{ $g->judul }}</b><small>{{ $g->tanggal_kegiatan?->format('d M Y') ?? 'Tanggal belum diisi' }} · {{ $g->deskripsi }}</small></div>
        @if($g->file_url)
          <a class="small-link" href="{{ $g->file_url }}" target="_blank" rel="noopener">Lihat file ↗</a>
        @else
          <span class="muted">File tidak ditemukan</span>
        @endif
        <details style="margin-top:10px">
          <summary class="soft-btn" style="display:inline-block;cursor:pointer">Edit Dokumentasi</summary>
          <form method="POST" action="{{ route('galeri.update', $g) }}" enctype="multipart/form-data" class="work-form" style="margin-top:12px">
            @csrf @method('PUT')
            <label>Judul<input name="judul" value="{{ $g->judul }}" required></label>
            <label>Tanggal kegiatan<input type="date" name="tanggal_kegiatan" value="{{ $g->tanggal_kegiatan?->format('Y-m-d') }}"></label>
            <label>Deskripsi<textarea name="deskripsi" rows="3">{{ $g->deskripsi }}</textarea></label>
            <label>Ganti file (opsional)<input type="file" name="file" accept=".jpg,.jpeg,.png,.webp,.mp4"></label>
            <button class="primary-btn" type="submit">Simpan Perubahan</button>
          </form>
        </details>
        <form method="POST" action="{{ route('galeri.destroy', $g) }}">@csrf @method('DELETE')<button class="danger-btn" type="submit" onclick="return confirm('Hapus dokumentasi?')">Hapus</button></form>
      </div>
    @empty<div class="empty-state">Belum ada dokumentasi. Unggah dokumentasi pertamamu melalui formulir di samping.</div>@endforelse
    <div style="margin-top:15px">{{ $galeris->links() }}</div>
  </section>
  <section class="form-card">
    <div class="surface-head"><div><h2>Unggah Dokumentasi</h2><p>Format JPG, PNG, WEBP, atau MP4 · Maksimal 25 MB</p></div></div>
    <form method="POST" action="{{ route('galeri.upload') }}" enctype="multipart/form-data">@csrf
      <label>Judul dokumentasi</label><input name="judul" value="{{ old('judul') }}" placeholder="Contoh: Rapat Kerja DPS 2026" required>
      <label>Tanggal kegiatan</label><input type="date" name="tanggal_kegiatan" value="{{ old('tanggal_kegiatan') }}">
      <label>Deskripsi singkat</label><textarea name="deskripsi" rows="4" placeholder="Ceritakan kegiatan secara singkat...">{{ old('deskripsi') }}</textarea>
      <label>Pilih file</label><input type="file" name="file" accept=".jpg,.jpeg,.png,.webp,.mp4" required>
      <button class="primary-btn" style="width:100%;margin-top:17px">↑ Unggah Dokumentasi</button>
    </form>
  </section>
</div>
@endsection