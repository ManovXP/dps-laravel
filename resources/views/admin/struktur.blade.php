@extends('layouts.dashboard')
@section('title', 'Struktur Pengurus')
@section('content')
<section class="workspace">
    <div class="workspace-head"><span class="eyebrow">ORGANISASI</span><h1>Struktur pengurus.</h1></div>
    <form class="surface" method="POST" enctype="multipart/form-data" action="{{ route('struktur.store') }}">
        @csrf
        <div class="quick-grid">
            <label>Nama<input name="nama" value="{{ old('nama') }}" required></label>
            <label>Jabatan<input name="jabatan" value="{{ old('jabatan') }}" required></label>
            <label>Divisi<input name="divisi" value="{{ old('divisi') }}"></label>
            <label>Level
                <select name="level" required>
                    @foreach([1 => 'Ketua / Wakil Ketua', 2 => 'Sekretaris / Bendahara', 3 => 'Ketua Komisi', 4 => 'Anggota Komisi'] as $level => $label)
                        <option value="{{ $level }}" @selected((int) old('level', 4) === $level)>{{ $level }} - {{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label>Komisi
                <select name="komisi">
                    <option value="">Pilih komisi</option>
                    @foreach(\App\Models\StrukturPengurus::COMMISSIONS as $commission)
                        <option value="{{ $commission }}" @selected(old('komisi') === $commission)>{{ $commission }}</option>
                    @endforeach
                </select>
            </label>
            <label>Urutan<input type="number" name="urutan" value="{{ old('urutan', 0) }}" min="0" required></label>
        </div>
        @include('admin.partials.photo-cropper', ['person' => null, 'showCropError' => true])
        <button class="primary-btn" type="submit">Tambah Pengurus</button>
    </form>
    <div class="surface" style="margin-top:16px">
        @foreach($pengurus as $person)
            <article class="data-row" style="display:block">
                <div class="data-main"><b>{{ $person->nama }}</b><small>{{ $person->jabatan }} · {{ $person->divisi ?: '-' }}</small></div>
                <details style="margin-top:10px"><summary class="soft-btn" style="display:inline-block;cursor:pointer">Edit Pengurus</summary>
                    <form method="POST" enctype="multipart/form-data" action="{{ route('struktur.update',$person) }}" style="margin-top:12px">
                        @csrf @method('PUT')
                        <div class="quick-grid">
                            <label>Nama<input name="nama" value="{{ $person->nama }}" required></label>
                            <label>Jabatan<input name="jabatan" value="{{ $person->jabatan }}" required></label>
                            <label>Divisi<input name="divisi" value="{{ $person->divisi }}"></label>
                            <label>Level
                                <select name="level" required>
                                    @foreach([1 => 'Ketua / Wakil Ketua', 2 => 'Sekretaris / Bendahara', 3 => 'Ketua Komisi', 4 => 'Anggota Komisi'] as $level => $label)
                                        <option value="{{ $level }}" @selected((int) $person->level === $level)>{{ $level }} - {{ $label }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label>Komisi
                                <select name="komisi">
                                    <option value="">Pilih komisi</option>
                                    @foreach(\App\Models\StrukturPengurus::COMMISSIONS as $commission)
                                        <option value="{{ $commission }}" @selected($person->komisi === $commission)>{{ $commission }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label>Urutan<input type="number" name="urutan" value="{{ $person->urutan }}" min="0" required></label>
                        </div>
                        @include('admin.partials.photo-cropper', ['person' => $person, 'showCropError' => false])
                        <button class="primary-btn">Simpan Perubahan</button>
                    </form>
                </details>
                <form method="POST" action="{{ route('struktur.destroy', $person) }}">
                    @csrf @method('DELETE')
                    <button class="danger-btn" type="submit">Hapus</button>
                </form>
            </article>
        @endforeach
        {{ $pengurus->links() }}
    </div>
</section>
@push('scripts')
<script>
document.querySelectorAll('[data-photo-cropper]').forEach(function (cropper) {
    const input = cropper.querySelector('[data-crop-source]');
    const canvas = cropper.querySelector('[data-crop-canvas]');
    const zoom = cropper.querySelector('[data-crop-zoom]');
    const error = cropper.querySelector('[data-crop-error]');
    const currentPhoto = cropper.querySelector('.photo-cropper-current');
    const placeholder = cropper.querySelector('.photo-cropper-placeholder');
    const ctx = canvas.getContext('2d');
    let image = null;
    let scale = 1;
    let offsetX = 0;
    let offsetY = 0;
    let dragging = false;
    let startX = 0;
    let startY = 0;

    function draw() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        ctx.fillStyle = '#eef3f8';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        if (!image) return;
        const base = Math.min(canvas.width / image.width, canvas.height / image.height);
        const width = image.width * base * scale;
        const height = image.height * base * scale;
        const x = (canvas.width - width) / 2 + offsetX;
        const y = (canvas.height - height) / 2 + offsetY;
        ctx.drawImage(image, x, y, width, height);
    }

    input.addEventListener('change', function () {
        const file = input.files && input.files[0];
        if (!file) return;
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            error.textContent = 'Pilih file JPG, PNG, atau WEBP.';
            input.value = '';
            return;
        }
        error.textContent = '';
        if (currentPhoto) currentPhoto.style.display = 'none';
        if (placeholder) placeholder.style.display = 'none';
        const reader = new FileReader();
        reader.onload = function () {
            image = new Image();
            image.onload = function () {
                scale = 1;
                offsetX = 0;
                offsetY = 0;
                zoom.value = '1';
                zoom.disabled = false;
                draw();
            };
            image.src = reader.result;
        };
        reader.readAsDataURL(file);
    });

    zoom.addEventListener('input', function () {
        scale = Number(zoom.value);
        draw();
    });

    canvas.addEventListener('pointerdown', function (event) {
        if (!image) return;
        dragging = true;
        startX = event.clientX - offsetX;
        startY = event.clientY - offsetY;
        canvas.setPointerCapture(event.pointerId);
    });
    canvas.addEventListener('pointermove', function (event) {
        if (!dragging) return;
        offsetX = event.clientX - startX;
        offsetY = event.clientY - startY;
        draw();
    });
    canvas.addEventListener('pointerup', function () { dragging = false; });

    const form = cropper.closest('form');
    form.addEventListener('submit', function (event) {
        if (!image) return;
        event.preventDefault();
        canvas.toBlob(function (blob) {
            if (!blob) return;
            const transfer = new DataTransfer();
            transfer.items.add(new File([blob], 'foto-pengurus.webp', { type: 'image/webp' }));
            input.files = transfer.files;
            form.submit();
        }, 'image/webp', 0.92);
    });
});
</script>
@endpush
@endsection
