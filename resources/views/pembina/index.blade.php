@extends('layouts.dashboard')
@section('title','Dashboard Pembina')
@section('crumb','Persetujuan Rekap')
@section('content')
<div class="page-heading">
  <div><span class="eyebrow">RUANG PEMBINA</span><h1>Persetujuan Rekap Aspirasi</h1><p>Periksa rangkuman yang diajukan Pengurus. Berikan persetujuan atau catatan revisi sebelum tindak lanjut dipublikasikan.</p></div>
</div>
<div class="stats-grid">
  <article class="stat-card"><span class="stat-icon">◷</span><div class="stat-label">Menunggu Tinjauan</div><div class="stat-value">{{ $pendingCount }}</div><div class="stat-note">Rekap yang perlu diperiksa</div></article>
  <article class="stat-card"><span class="stat-icon">✓</span><div class="stat-label">Telah Disetujui</div><div class="stat-value">{{ $approvedCount }}</div><div class="stat-note">Rekap sudah mendapat ACC</div></article>
  <article class="stat-card"><span class="stat-icon">↻</span><div class="stat-label">Perlu Revisi</div><div class="stat-value">{{ $revisionCount }}</div><div class="stat-note">Menunggu perbaikan Pengurus</div></article>
  <article class="stat-card"><span class="stat-icon">▣</span><div class="stat-label">Disampaikan</div><div class="stat-value">{{ $deliveredCount }}</div><div class="stat-note">Tindak lanjut telah dipublikasikan</div></article>
</div>
<div class="surface">
  <div class="surface-head"><div><h2>Rekap Menunggu Persetujuan</h2><p>Pastikan isi rekap sudah jelas dan sesuai aspirasi yang diterima</p></div><span class="pill amber">{{ $pendingCount }} antrean</span></div>
  @forelse($aspirasis as $a)
    <article class="review-card">
      <div class="surface-head"><div><span class="pill">{{ $a->kategori }}</span><h2>{{ $a->kelas }}</h2><small style="color:#98a5b6;font-size:9px">Diajukan {{ $a->rekap_submitted_at?->format('d M Y, H:i') ?? '—' }}</small></div><span class="pill amber">Menunggu ACC</span></div>
      <p><b>Isi aspirasi</b><br>{{ $a->isi }}</p>
      <div class="quote"><b style="display:block;margin-bottom:5px;color:#365273">Rangkuman dari Pengurus</b>{{ $a->rekap ?: 'Belum ada catatan rekap khusus.' }}</div>
      @if($a->revision_note)<p class="warning-text">Catatan revisi sebelumnya: {{ $a->revision_note }}</p>@endif
      <form method="POST" action="{{ route('pembina.approve',$a) }}" class="inline-form">@csrf<input type="hidden" name="aksi" value="acc"><button class="primary-btn">✓ Setujui Rekap</button></form>
      <form method="POST" action="{{ route('pembina.approve',$a) }}" class="reject-form">@csrf<input type="hidden" name="aksi" value="tolak"><input name="catatan" placeholder="Tuliskan catatan revisi jika perlu..." required><button class="danger-btn">Minta Revisi</button></form>
    </article>
  @empty
    <div class="empty-state">Tidak ada rekap yang menunggu persetujuan saat ini. Terima kasih sudah meninjau.</div>
  @endforelse
  <div style="margin-top:15px">{{ $aspirasis->links() }}</div>
</div>
@endsection