<article class="org-node">
    <div class="org-avatar">
        @if($person->foto && \Illuminate\Support\Facades\Storage::disk('public')->exists($person->foto))
            <img src="{{ asset('storage/' . ltrim($person->foto, '/')) }}" alt="Foto {{ $person->nama }}">
        @else
            <span aria-hidden="true">{{ mb_strtoupper(mb_substr($person->nama, 0, 1)) }}</span>
        @endif
    </div>
    <div class="org-nameplate">
        <b>{{ $person->nama }}</b>
        <small>{{ $person->jabatan }}</small>
    </div>
</article>
