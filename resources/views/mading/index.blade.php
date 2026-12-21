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
        @foreach($madings as $mading)
            <article class="data-row">
                <div class="data-main">
                    <b>{{ $mading->judul }}</b>
                    <small>{{ ucfirst($mading->status) }} · {{ $mading->kategori }}</small>
                    @if($mading->rejection_note)
                        <small class="warning-text">Catatan: {{ $mading->rejection_note }}</small>
                    @endif
                </div>
                @if(in_array($mading->status, ['draft', 'ditolak'], true))
                    <div>
                        <a class="soft-btn" href="{{ route('mading.edit', $mading) }}">Edit / Ajukan Ulang</a>
                        <form method="POST" action="{{ route('mading.destroy', $mading) }}" style="display:inline">
                            @csrf @method('DELETE')
                            <button class="danger-btn" type="submit">Hapus</button>
                        </form>
                    </div>
                @endif
            </article>
        @endforeach
    </div>
    {{ $madings->links() }}
</section>
@endsection
