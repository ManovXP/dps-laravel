<div class="photo-cropper-field" data-photo-cropper>
    <span class="photo-cropper-label">Foto pengurus</span>
    <div class="photo-cropper-frame">
        <canvas width="300" height="300" data-crop-canvas aria-label="Pratinjau crop foto pengurus"></canvas>
        @if($person?->foto && \Illuminate\Support\Facades\Storage::disk('public')->exists($person->foto))
            <img class="photo-cropper-current"
                src="{{ asset('storage/' . ltrim($person->foto, '/')) }}" alt="Foto {{ $person->nama }}">
        @else
            <span class="photo-cropper-placeholder">Pilih foto</span>
        @endif
    </div>
    <label>Pilih foto
        <input type="file" name="foto" accept="image/png,image/jpeg,image/webp" data-crop-source
            aria-label="Pilih foto pengurus untuk dipotong">
    </label>
    <label>Zoom
        <input type="range" min="1" max="3" step="0.01" value="1" data-crop-zoom disabled
            aria-label="Perbesar atau perkecil foto">
    </label>
    <small class="muted">Geser foto di dalam lingkaran untuk mengatur posisi. Foto dipotong persegi 1:1.</small>
    <small data-crop-error role="alert"></small>
    @if($showCropError ?? false)
        @error('foto')<small class="error-text">{{ $message }}</small>@enderror
    @endif
</div>
