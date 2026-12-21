@extends('layouts.dashboard')
@section('title', 'Moderasi Kesan dan Pesan')
@section('content')
<section class="workspace">
    <div class="workspace-head"><span class="eyebrow">MODERASI</span><h1>Kesan dan pesan.</h1></div>
    <div class="surface">
        @forelse($feedback as $item)
            <article class="data-row">
                <div class="data-main">
                    <b>{{ $item->nama ?: 'Anonim' }} · Rating {{ $item->rating }}</b>
                    <small>{{ $item->event?->nama }}</small>
                    <p>{{ $item->pesan }}</p>
                </div>
                <form method="POST" action="{{ route('kesan-pesan.toggle', $item) }}" style="display:inline">
                    @csrf @method('PATCH')
                    <button class="soft-btn" type="submit">{{ $item->is_approved ? 'Sembunyikan' : 'Setujui' }}</button>
                </form>
                <form method="POST" action="{{ route('kesan-pesan.destroy', $item) }}" style="display:inline">
                    @csrf @method('DELETE')
                    <button class="danger-btn" type="submit">Hapus</button>
                </form>
            </article>
        @empty
            <p class="muted">Belum ada masukan.</p>
        @endforelse
        {{ $feedback->links() }}
    </div>
</section>
@endsection
