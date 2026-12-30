@extends('layouts.dashboard')
@section('title', 'Backup Data')
@section('content')
<section class="workspace">
    <div class="workspace-head">
        <span class="eyebrow">KEAMANAN DATA</span>
        <h1>Backup data sistem.</h1>
        <p class="muted">Buat salinan basis data secara manual.</p>
    </div>
    <div class="surface">
        <h2>Backup manual</h2>
        <p>File SQL akan dibuat pada folder <code>storage/app/backups</code>.</p>
        <form method="POST" action="{{ route('admin.backup.create') }}">
            @csrf
            <button class="primary-btn" type="submit">+ Buat Backup Sekarang</button>
        </form>
        <form method="POST" action="{{ route('admin.backup.download') }}" class="inline-block" style="margin-top:12px">
            @csrf
            <button class="primary-btn" type="submit">Download Backup Database (.sql)</button>
        </form>
    </div>
    <div class="surface" style="margin-top:16px">
        <h2>Riwayat backup</h2>
        @forelse($backups as $b)
            <div class="data-row">
                <div class="data-main">
                    <b>{{ $b->nama_file }}</b>
                    <small>{{ \Carbon\Carbon::parse($b->created_at)->format('d M Y H:i') }}</small>
                </div>
                <span class="pill green">{{ $b->status }}</span>
                <a class="soft-btn" href="{{ route('admin.backup.file.download', $b->nama_file) }}">Unduh SQL</a>
                <form method="POST" action="{{ route('admin.backup.destroy', $b->nama_file) }}" style="display:inline"
                    onsubmit="return confirm('Yakin ingin menghapus file backup ini? Tindakan ini tidak dapat dibatalkan.');">
                    @csrf
                    @method('DELETE')
                    <button class="danger-btn" type="submit">Hapus</button>
                </form>
            </div>
        @empty
            <p class="muted">Belum ada riwayat backup.</p>
        @endforelse
        {{ $backups->links() }}
    </div>
</section>
@endsection
