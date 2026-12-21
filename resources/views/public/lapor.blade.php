@extends('layouts.app') @section('title','Lapor DPS · Aspirasi Siswa') @section('content')<section class="form-shell"><div class="form-intro"><span class="eyebrow">RUANG ASPIRASI</span><h1>Suaramu punya<br><em>arti dan dampak.</em></h1><p>Sampaikan aspirasi, masukan, atau laporan kepada DPS. Formulir ini tidak meminta nama dan dapat dikirim tanpa login.</p><div class="privacy-note">♢ <span><b>Anonim untuk publik dan panitia.</b><br>Data yang diminta hanya kelas, kategori, dan isi aspirasi.</span></div></div><form class="form-card" method="POST" action="{{ route('aspirasi.submit') }}">
    @csrf
    <h2>Formulir Lapor DPS</h2>
    <p class="muted">Isi dengan jelas agar aspirasi dapat ditindaklanjuti.</p>
    <label>Kelas
        <select name="kelas" required>
            <option value="">Pilih kelas</option>
            @foreach(['X A','X B','X C','XI A','XI B','XI C','XII A','XII B','XII C'] as $k)
                <option value="{{ $k }}" @selected(old('kelas') === $k)>{{ $k }}</option>
            @endforeach
        </select>
        @error('kelas')<small class="error-text">{{ $message }}</small>@enderror
    </label>
    <label>Kategori laporan
        <select name="kategori" required>
            <option value="">Pilih kategori</option>
            @foreach($categories as $c)
                <option value="{{ $c }}" @selected(old('kategori') === $c)>{{ $c }}</option>
            @endforeach
        </select>
        @error('kategori')<small class="error-text">{{ $message }}</small>@enderror
    </label>
    <label>Isi aspirasi / laporan
        <textarea name="isi" rows="6" minlength="10" maxlength="5000" placeholder="Tuliskan aspirasi atau laporanmu secara jelas dan santun..." required>{{ old('isi') }}</textarea>
        @error('isi')<small class="error-text">{{ $message }}</small>@enderror
    </label>
    <div class="form-hint">Pastikan isi laporan tidak memuat data pribadi orang lain.</div>
    <button class="btn primary full">Kirim Aspirasi →</button>
</form>
</section>
@endsection
