@extends('layouts.dashboard')
@section('title','Riwayat ACC')
@section('crumb','Riwayat ACC')
@section('content')
<div class="page-heading"><div><span class="eyebrow">ARSIP PERSETUJUAN</span><h1>Riwayat ACC & Revisi</h1><p>Daftar rekap aspirasi yang sudah ditinjau Pembina, baik disetujui maupun dikembalikan untuk revisi.</p></div></div>
<div class="surface">
  <div class="surface-head"><div><h2>Riwayat Peninjauan</h2><p>Catatan keputusan Pembina</p></div></div>
  <div class="table-wrap"><table><thead><tr><th>Rekap / Kelas</th><th>Kategori</th><th>Tanggal Diajukan</th><th>Keputusan</th><th>Keterangan</th></tr></thead><tbody>
  @forelse($aspirasis as $a)
    <tr><td><b>{{ $a->kelas }}</b><br><span style="color:#94a2b5">{{ \Illuminate\Support\Str::limit($a->rekap,65) }}</span></td><td>{{ $a->kategori }}</td><td>{{ $a->rekap_submitted_at?->format('d M Y') ?? '—' }}</td><td>@if($a->approved_at)<span class="pill green">Di-ACC</span>@else<span class="pill red">Perlu Revisi</span>@endif</td><td>{{ $a->revision_note ?: 'Rekap telah disetujui Pembina.' }}</td></tr>
  @empty<tr><td colspan="5"><div class="empty-state">Belum ada riwayat peninjauan.</div></td></tr>@endforelse
  </tbody></table></div>
  <div style="margin-top:15px">{{ $aspirasis->links() }}</div>
</div>
@endsection