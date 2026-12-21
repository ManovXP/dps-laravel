@extends('layouts.app')
@section('title', 'Kesan dan Pesan Event')
@section('content')
<section class="narrow-section">
    <span class="eyebrow">RUANG EVALUASI</span>
    <h1>Setiap cerita<br><em>membantu kami tumbuh.</em></h1>
    <p>Bagikan kesan dan pesanmu untuk kegiatan DPS sebagai bahan evaluasi bersama.</p>
    <form class="form-card" method="POST" action="{{ route('event.feedback') }}">
        @csrf
        <label>Pilih kegiatan
            <select name="event_id" required>
                @foreach($events as $e)
                    <option value="{{ $e->id }}" @selected(old('event_id') == $e->id)>{{ $e->nama }}</option>
                @endforeach
            </select>
            @error('event_id')<small class="error-text">{{ $message }}</small>@enderror
        </label>
        <label>Bagaimana pengalamanmu?</label>
        <div class="rating-grid">
            @foreach([1=>'Kurang Baik',2=>'Cukup',3=>'Baik',4=>'Seru'] as $v=>$t)
                <label>
                    <input type="radio" name="rating" value="{{ $v }}" @checked(old('rating') == $v) required>
                    <span>☆<small>{{ $t }}</small></span>
                </label>
            @endforeach
        </div>
        @error('rating')<small class="error-text">{{ $message }}</small>@enderror
        <label>Nama (opsional)<input name="nama" value="{{ old('nama') }}" placeholder="Boleh dikosongkan"></label>
        <label>Kesan<textarea name="kesan" rows="3" placeholder="Apa yang paling berkesan?">{{ old('kesan') }}</textarea></label>
        <label>Pesan dan saran<textarea name="pesan" rows="4" required placeholder="Tuliskan masukan untuk kegiatan selanjutnya...">{{ old('pesan') }}</textarea></label>
        @error('pesan')<small class="error-text">{{ $message }}</small>@enderror
        <button class="btn primary full">Kirim Kesan dan Pesan</button>
    </form>

    @if($approvedFeedback->isNotEmpty())
        <section class="section">
            <div class="section-head"><span class="eyebrow">PUBLIK</span><h2>Kesan yang disetujui</h2></div>
            @foreach($approvedFeedback as $item)
                <article class="quote">
                    <b>{{ $item->nama ?: 'Anonim' }}</b>
                    <p>{{ $item->pesan }}</p>
                    @if($item->event)<small>{{ $item->event->nama }}</small>@endif
                </article>
            @endforeach
        </section>
    @endif
</section>
@endsection
