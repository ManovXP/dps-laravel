@extends('layouts.dashboard')
@section('title', 'Kelola Event')
@section('content')
<section class="workspace">
    <div class="workspace-head"><span class="eyebrow">KEGIATAN</span><h1>Event DPS.</h1></div>
    <form class="surface" method="POST" action="{{ route('events.store') }}">
        @csrf
        <label>Nama event<input name="nama" value="{{ old('nama') }}" required></label>
        <label>Tanggal<input type="date" name="tanggal" value="{{ old('tanggal') }}"></label>
        <label>Deskripsi<textarea name="deskripsi" rows="4">{{ old('deskripsi') }}</textarea></label>
        <button class="primary-btn" type="submit">Tambah Event</button>
    </form>
    <div class="surface" style="margin-top:16px">
        @forelse($events as $event)
            <article class="data-row">
                <div class="data-main"><b>{{ $event->nama }}</b><small>{{ $event->tanggal?->format('d M Y') }}</small></div>
                <details style="margin-top:10px"><summary class="soft-btn" style="display:inline-block;cursor:pointer">Edit Event</summary>
                    <form method="POST" action="{{ route('events.update',$event) }}" style="margin-top:12px">
                        @csrf @method('PUT')
                        <label>Nama event<input name="nama" value="{{ $event->nama }}" required></label>
                        <label>Tanggal<input type="date" name="tanggal" value="{{ $event->tanggal?->format('Y-m-d') }}"></label>
                        <label>Deskripsi<textarea name="deskripsi">{{ $event->deskripsi }}</textarea></label>
                        <button class="primary-btn">Simpan Perubahan</button>
                    </form>
                </details>
                <form method="POST" action="{{ route('events.destroy', $event) }}" style="margin-top:8px">
                    @csrf @method('DELETE')
                    <button class="danger-btn" type="submit" onclick="return confirm('Hapus event ini?')">Hapus</button>
                </form>
            </article>
        @empty<p class="muted">Belum ada event. Tambahkan event pertama melalui formulir di atas.</p>
        @endforelse
        {{ $events->links() }}
    </div>
</section>
@endsection
