@extends('layouts.dashboard')
@section('title', 'Struktur Pengurus')
@section('content')
<section class="workspace">
    <div class="workspace-head"><span class="eyebrow">ORGANISASI</span><h1>Struktur pengurus.</h1></div>
    <form class="surface" method="POST" enctype="multipart/form-data" action="{{ route('struktur.store') }}">
        @csrf
        <div class="quick-grid">
            <label>Nama<input name="nama" value="{{ old('nama') }}" required></label>
            <label>Jabatan<input name="jabatan" value="{{ old('jabatan') }}" required></label>
            <label>Divisi<input name="divisi" value="{{ old('divisi') }}"></label>
            <label>Urutan<input type="number" name="urutan" value="{{ old('urutan', 0) }}" min="0" required></label>
        </div>
        <label>Foto<input type="file" name="foto" accept="image/png,image/jpeg,image/webp"></label>
        <button class="primary-btn" type="submit">Tambah Pengurus</button>
    </form>
    <div class="surface" style="margin-top:16px">
        @foreach($pengurus as $person)
            <article class="data-row">
                <div class="data-main"><b>{{ $person->nama }}</b><small>{{ $person->jabatan }} · {{ $person->divisi ?: '-' }}</small></div>
                <form method="POST" action="{{ route('struktur.destroy', $person) }}">
                    @csrf @method('DELETE')
                    <button class="danger-btn" type="submit">Hapus</button>
                </form>
            </article>
        @endforeach
        {{ $pengurus->links() }}
    </div>
</section>
@endsection
