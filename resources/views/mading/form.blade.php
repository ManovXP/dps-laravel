@extends('layouts.dashboard')

@section('title', $mading->exists ? 'Edit Mading' : 'Buat Mading')

@section('content')
<section class="narrow-section">
    <span class="eyebrow">PUBLIKASI DPS</span>
    <h1>{{ $mading->exists ? 'Edit konten' : 'Buat konten' }}<br><em>mading online.</em></h1>
    <form class="form-card" method="POST" enctype="multipart/form-data"
        action="{{ $mading->exists ? route('mading.update', $mading) : route('mading.store') }}">
        @csrf
        @if($mading->exists) @method('PUT') @endif
        <label>Judul
            <input name="judul" value="{{ old('judul', $mading->judul) }}" required maxlength="180">
            @error('judul')<small class="error-text">{{ $message }}</small>@enderror
        </label>
        <label>Kategori
            <select name="kategori" required>
                @foreach($categories as $c)
                    <option value="{{ $c }}" @selected(old('kategori', $mading->kategori) === $c)>{{ $c }}</option>
                @endforeach
            </select>
            @error('kategori')<small class="error-text">{{ $message }}</small>@enderror
        </label>
        <label>Isi konten
            <textarea name="isi" rows="8" required>{{ old('isi', $mading->isi) }}</textarea>
            @error('isi')<small class="error-text">{{ $message }}</small>@enderror
        </label>
        @if($mading->gambar_url)
            <img src="{{ $mading->gambar_url }}" alt="Gambar mading saat ini" style="max-width:100%;max-height:240px;object-fit:contain;border-radius:12px">
        @endif
        <label>Gambar (opsional)
            <input type="file" name="gambar" accept="image/png,image/jpeg,image/webp">
            <small class="muted">JPG/PNG/WebP, maksimal 5 MB.</small>
            @error('gambar')<small class="error-text">{{ $message }}</small>@enderror
        </label>
        <button class="btn primary" type="submit">
            {{ $mading->exists && $mading->status === 'terbit' && Auth::user()->role === 'admin' ? 'Simpan Perubahan' : 'Ajukan ke Admin' }}
        </button>
        <button class="soft-btn" type="submit" name="save_draft" value="1">Simpan sebagai Draft</button>
    </form>
</section>
@endsection
