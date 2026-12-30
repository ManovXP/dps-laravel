@extends('layouts.dashboard')

@section('title', 'Kelola Aspirasi')

@section('content')
<section class="workspace">
    <div class="workspace-head">
        <span class="eyebrow">MANAJEMEN ASPIRASI</span>
        <h1>Daftar aspirasi siswa.</h1>
        <p class="muted">
            Identitas pengirim tidak dikumpulkan. Kelola proses dan rekap tindak lanjut sesuai alur DPS.
        </p>
    </div>

    <form class="surface" method="GET" action="{{ route('aspirasi.index') }}" style="margin-bottom:16px">
        <div class="quick-grid">
            <label>
                Status
                <select name="status">
                    <option value="">Semua</option>
                    @foreach(['Diterima', 'Diproses', 'Disampaikan'] as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                Kategori
                <select name="kategori">
                    <option value="">Semua</option>
                    @foreach($categories as $category)
                        <option value="{{ $category }}" @selected(request('kategori') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                Kelas
                <input name="kelas" value="{{ request('kelas') }}" placeholder="Contoh: X">
            </label>
            <label>
                Tanggal mulai
                <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}">
            </label>
            <label>
                Tanggal selesai
                <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}">
            </label>
        </div>
        <button class="primary-btn" type="submit">Terapkan Filter</button>
    </form>

    @foreach($aspirasis as $a)
        <article class="panel work-card">
            <div class="row-between">
                <div>
                    <span class="tag">{{ $a->kategori }}</span>
                    <h2>{{ $a->kelas }}</h2>
                    <small class="muted">{{ $a->submitted_at?->format('d M Y, H:i') }}</small>
                </div>
                <span class="status-pill {{ strtolower($a->status) }}">{{ $a->status }}</span>
            </div>

            <p>{{ $a->isi }}</p>

            @if($a->revision_note)
                <p class="warning-text">Revisi Pembina: {{ $a->revision_note }}</p>
            @endif

            @if(in_array(Auth::user()->role, ['pengurus', 'admin']) && $a->approved_at === null && $a->status !== 'Disampaikan')
                <details class="work-form aspirasi-editor">
                    <summary class="soft-btn" style="display:inline-block;cursor:pointer">Ubah status / rekap</summary>
                    <form method="POST" action="{{ route('aspirasi.update', $a) }}" class="work-form" style="margin-top:12px">
                        @csrf
                        @method('PATCH')
                        <label>
                            Status
                            <select name="status">
                                <option @selected($a->status === 'Diterima')>Diterima</option>
                                <option @selected($a->status === 'Diproses')>Diproses</option>
                            </select>
                        </label>
                        <label>
                            Rekap / ringkasan
                            <textarea name="rekap" rows="2">{{ $a->rekap }}</textarea>
                        </label>
                        <button class="btn light">Simpan Perubahan</button>
                    </form>
                </details>

                @if($a->status === 'Diproses')
                    <form method="POST" action="{{ route('aspirasi.recap', $a) }}" class="recap-action">
                        @csrf
                        <button class="btn primary">Sampaikan ke Pembina</button>
                    </form>
                @endif
            @endif

            @if(Auth::user()->role === 'admin' && $a->approved_at && $a->status !== 'Disampaikan')
                <hr>
                <b>Rekap telah di-ACC Pembina.</b>
                <form method="POST" action="{{ route('aspirasi.finalize', $a) }}" class="work-form">
                    @csrf
                    <label>
                        Progres tindak lanjut
                        <textarea name="progres" required>{{ $a->progres }}</textarea>
                    </label>
                    <label>
                        Evaluasi
                        <textarea name="evaluasi" required>{{ $a->evaluasi }}</textarea>
                    </label>
                    <label>
                        Catatan DPS
                        <textarea name="catatan">{{ $a->catatan }}</textarea>
                    </label>
                    <button class="btn primary">Publikasikan hasil & tandai Disampaikan</button>
                </form>
            @elseif(Auth::user()->role === 'admin')
                <p class="muted">Mode pantau Admin: proses aspirasi dikelola oleh Pengurus.</p>
            @endif
        </article>
    @endforeach

    {{ $aspirasis->links() }}
</section>

@push('scripts')
<script>
document.querySelectorAll('.aspirasi-editor').forEach(function (editor) {
    editor.addEventListener('toggle', function () {
        const action = editor.parentElement.querySelector('.recap-action');
        if (action) action.hidden = editor.open;
    });
});
</script>
@endpush
@endsection
