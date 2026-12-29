<section class="section org-chart-section" id="struktur-pengurus" data-scroll-section>
    <div class="section-head">
        <span class="eyebrow">STRUKTUR ORGANISASI</span>
        <h2>Pengurus DPS</h2>
    </div>
    @if($pengurus->isNotEmpty())
        @php
            $leaders = $pengurus->where('level', 1)
                ->sortBy(fn ($person) => array_search($person->jabatan, ['Ketua', 'Wakil Ketua'], true));
            $coreTeam = $pengurus->where('level', 2)
                ->sortBy(fn ($person) => array_search($person->jabatan, ['Sekretaris', 'Bendahara'], true));
        @endphp
        <div class="org-chart">
            <div class="org-tier org-leadership">
                <h3>Ketua & Wakil Ketua</h3>
                <div class="org-tier-members">
                    @forelse($leaders as $person)
                        @include('public.partials.org-member', ['person' => $person])
                    @empty
                        <p class="org-empty">Belum ada data ketua dan wakil ketua.</p>
                    @endforelse
                </div>
            </div>

            <div class="org-tier org-core">
                <h3>Sekretaris & Bendahara</h3>
                <div class="org-tier-members">
                    @forelse($coreTeam as $person)
                        @include('public.partials.org-member', ['person' => $person])
                    @empty
                        <p class="org-empty">Belum ada data sekretaris dan bendahara.</p>
                    @endforelse
                </div>
            </div>

            <div class="org-commissions">
                @foreach(\App\Models\StrukturPengurus::COMMISSIONS as $commission)
                    @php
                        $members = $pengurus->where('komisi', $commission)->sortBy('urutan');
                        $commissionLeaders = $members->where('jabatan', 'Ketua Komisi');
                        $commissionMembers = $members->where('jabatan', 'Anggota');
                    @endphp
                    <article class="org-commission">
                        <h3>{{ $commission }}</h3>
                        <div class="org-commission-members">
                            @forelse($commissionLeaders as $person)
                                @include('public.partials.org-member', ['person' => $person])
                            @empty
                                <p class="org-empty">Ketua komisi belum ditambahkan.</p>
                            @endforelse
                            @foreach($commissionMembers as $person)
                                @include('public.partials.org-member', ['person' => $person])
                            @endforeach
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    @else
        <div class="empty-state">Struktur pengurus belum ditambahkan.</div>
    @endif
</section>
