@extends('layouts.dashboard')

@section('title', 'Mading Saya')

@section('content')
<section class="workspace">
    <div class="page-heading">
        <div>
            <span class="eyebrow">PUBLIKASI</span>
            <h1>Mading Saya</h1>
            <p class="muted">Kelola draft, revisi, dan publikasi mading.</p>
        </div>
        <a class="primary-btn" href="{{ route('mading.create') }}">+ Buat Mading</a>
    </div>

    <div class="surface">
        @forelse($madings as $mading)
            <article class="data-row" style="gap:16px;align-items:flex-start">
                @if($mading->gambar_url)
                    <img src="{{ $mading->gambar_url }}" alt="{{ $mading->judul }}" style="width:120px;height:90px;object-fit:cover;border-radius:10px">
                @endif
                <div class="data-main">
                    <b>{{ $mading->judul }}</b>
                    <small>{{ ucfirst($mading->status) }} · {{ $mading->kategori }}</small>
                    @if($mading->rejection_note)
                        <small class="warning-text">Catatan: {{ $mading->rejection_note }}</small>
                    @endif
                </div>
                @if(Auth::user()->role === 'admin' || in_array($mading->status, ['draft', 'ditolak'], true))
                    <div>
                        <a class="soft-btn" href="{{ route('mading.edit', $mading) }}">Edit / Ajukan Ulang</a>
                        <form method="POST" action="{{ route('mading.destroy', $mading) }}" style="display:inline"
                            onsubmit="return confirm('Yakin ingin menghapus mading ini? Tindakan ini tidak dapat dibatalkan.');">
                            @csrf @method('DELETE')
                            <button class="danger-btn" type="submit">Hapus</button>
                        </form>
                    </div>
                @endif
            </article>
        @empty<p class="muted">Belum ada konten mading. Klik “Buat Mading” untuk mulai.</p>
        @endforelse
    </div>
    {{ $madings->links() }}
</section>
@endsection
