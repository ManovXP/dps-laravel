@extends('layouts.app')

@section('title', 'Tentang Kami · DPS')

@section('content')
<section class="page-hero">
    <span class="eyebrow">TENTANG DPS</span>
    <h1>Bergerak untuk siswa,<br><em>bersama seluruh sekolah.</em></h1>
</section>

<section class="section intro-grid">
    <div>
        <span class="eyebrow">SEJARAH SINGKAT</span>
        <h2>DPS SMAIT Nurul Fikri</h2>
    </div>
    <div>
        <p class="lead">Dewan Perwakilan Siswa adalah wadah representasi siswa untuk menyampaikan aspirasi, mengawasi pelaksanaan program siswa, dan mendorong kolaborasi yang konstruktif.</p>
    </div>
</section>

<section class="section blue-panel">
    <div class="feature-grid">
        <article><span>01</span><h3>Visi</h3><p>Terwujudnya DPS yang kredibel, inspiratif, komunikatif, kontributif, dan terbuka.</p></article>
        <article><span>02</span><h3>Misi</h3><p>Mendukung visi sekolah, bersinergi dengan organisasi siswa, dan mengawal aspirasi siswa secara bertanggung jawab.</p></article>
        <article><span>03</span><h3>Kontak Resmi</h3><p>Informasi dan aspirasi resmi dapat disampaikan melalui kanal Lapor DPS dan kontak sekolah SMAIT Nurul Fikri.</p></article>
    </div>
</section>

<section class="section">
    <div class="section-head"><span class="eyebrow">STRUKTUR ORGANISASI</span><h2>Pengurus DPS</h2></div>
    <div class="cards">
        @forelse($pengurus as $person)
            <article class="content-card">
                @if($person->foto)
                    <img class="media-cover" src="{{ asset('storage/'.$person->foto) }}" alt="{{ $person->nama }}">
                @endif
                <h3>{{ $person->nama }}</h3>
                <p><b>{{ $person->jabatan }}</b><br>{{ $person->divisi ?: 'DPS SMAIT Nurul Fikri' }}</p>
            </article>
        @empty
            <div class="empty-state">Struktur pengurus belum ditambahkan.</div>
        @endforelse
    </div>
</section>
@endsection
