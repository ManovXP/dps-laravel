@extends('layouts.app')

@section('title', 'Aspirasi Terkirim')

@section('content')
<section class="narrow-section">
    <div class="success-mark">✓</div>
    <span class="eyebrow">ASPIRASI DITERIMA</span>
    <h1>Terima kasih sudah<br><em>berani bersuara.</em></h1>
    <p>Aspirasi kamu sudah tersimpan. Simpan kode pelacakan di bawah untuk melihat status dan hasil tindak lanjutnya.</p>
    <div class="tracking-box">
        <small>KODE PELACAKAN PRIBADI</small>
        <strong id="tracking-code">{{ $code }}</strong>
        <button type="button" class="btn light" id="copy-code">Salin kode</button>
    </div>
    <p class="muted">Kode ini hanya ditampilkan sekali. Simpan di tempat aman.</p>
    <a class="btn primary" href="{{ route('status.form') }}">Cek Status Aspirasi →</a>
</section>
@endsection

@push('scripts')
<script>
document.getElementById('copy-code').addEventListener('click', function () {
    const code = document.getElementById('tracking-code').innerText;
    const button = this;

    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(code).then(function () {
            button.textContent = 'Tersalin!';
        });
        return;
    }

    const input = document.createElement('textarea');
    input.value = code;
    input.style.position = 'fixed';
    input.style.opacity = '0';
    document.body.appendChild(input);
    input.select();
    document.execCommand('copy');
    document.body.removeChild(input);
    button.textContent = 'Tersalin!';
});
</script>
@endpush
