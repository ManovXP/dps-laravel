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
        @foreach($events as $event)
            <article class="data-row">
                <div class="data-main"><b>{{ $event->nama }}</b><small>{{ $event->tanggal?->format('d M Y') }}</small></div>
                <form method="POST" action="{{ route('events.destroy', $event) }}">
                    @csrf @method('DELETE')
                    <button class="danger-btn" type="submit">Hapus</button>
                </form>
            </article>
        @endforeach
        {{ $events->links() }}
    </div>
</section>
@endsection
