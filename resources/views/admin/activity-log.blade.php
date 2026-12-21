@extends('layouts.dashboard')
@section('title', 'Log Aktivitas')
@section('content')
<section class="workspace">
    <div class="workspace-head"><span class="eyebrow">AUDIT SISTEM</span><h1>Log aktivitas.</h1></div>
    <div class="surface">
        @foreach($logs as $log)
            <article class="data-row">
                <div class="data-main"><b>{{ $log->aktivitas }}</b><small>{{ $log->detail ?: '-' }} · {{ $log->created_at->format('d M Y H:i') }}</small></div>
                <span class="pill">{{ $log->user?->name ?: 'Sistem' }}</span>
            </article>
        @endforeach
        {{ $logs->links() }}
    </div>
</section>
@endsection
