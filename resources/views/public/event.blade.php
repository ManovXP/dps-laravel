@extends('layouts.app')
@section('title', 'Kesan dan Pesan Event')
@section('content')
<section class="narrow-section">
    <span class="eyebrow">RUANG EVALUASI</span>
    <h1>Setiap cerita<br><em>membantu kami tumbuh.</em></h1>
    <p>Bagikan penilaian tentang kegiatan, pelayanan, atau kinerja DPS sebagai bahan evaluasi bersama.</p>
    <form class="form-card" method="POST" action="{{ route('event.feedback') }}">
        @csrf
        <label>Jenis kesan dan pesan
            <select name="kategori" id="feedback-category" required>
                @foreach(['Kegiatan DPS','Pelayanan DPS','Kinerja Pengurus','Lainnya'] as $category)
                    <option value="{{ $category }}" @selected(old('kategori','Kegiatan DPS') === $category)>{{ $category }}</option>
                @endforeach
            </select>
        </label>
        <label id="event-field">Pilih kegiatan
            <select name="event_id" id="feedback-event">
                <option value="">Pilih kegiatan</option>
                @foreach($events as $e)
                    <option value="{{ $e->id }}" @selected(old('event_id') == $e->id)>{{ $e->nama }}</option>
                @endforeach
            </select>
            @error('event_id')<small class="error-text">{{ $message }}</small>@enderror
        </label>
        <label>Bagaimana pengalamanmu?</label>
        <div class="rating-grid">
            @foreach([1=>'Kurang Baik',2=>'Cukup Baik',3=>'Baik',4=>'Sangat Baik'] as $v=>$t)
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
                    <p><b>{{ $item->kategori ?: 'Kegiatan DPS' }}</b> · {{ [1=>'Kurang Baik',2=>'Cukup Baik',3=>'Baik',4=>'Sangat Baik'][$item->rating] ?? '—' }}</p>
                    @if($item->kesan)<p>{{ $item->kesan }}</p>@endif
                    <p>{{ $item->pesan }}</p>
                    @if($item->event)<small>{{ $item->event->nama }}</small>@endif
                </article>
            @endforeach
        </section>
    @endif
</section>
@push('scripts')
<script>
(function () {
    const category = document.getElementById('feedback-category');
    const eventField = document.getElementById('event-field');
    const eventSelect = document.getElementById('feedback-event');
    if (!category || !eventField || !eventSelect) return;
    function syncEventField() {
        const required = category.value === 'Kegiatan DPS';
        eventField.hidden = !required;
        eventSelect.required = required;
        if (!required) eventSelect.value = '';
    }
    category.addEventListener('change', syncEventField);
    syncEventField();
})();
</script>
@endpush
@endsection
