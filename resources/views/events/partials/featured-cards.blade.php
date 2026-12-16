@php
    $stubColors = ['#6D3FE0', '#FF6B2C', '#2563EB', '#059669', '#DB2777', '#7C3AED', '#EA580C', '#0891B2'];
    $userRegisteredIds = [];

    if (auth()->check()) {
        $regModel = class_exists(\App\Models\Registration::class)
            ? \App\Models\Registration::class
            : (class_exists(\App\Models\EventRegistration::class)
                ? \App\Models\EventRegistration::class
                : null);

        if ($regModel) {
            $userRegisteredIds = $regModel::where('user_id', auth()->id())
                ->where('status', '!=', 'cancelled')
                ->pluck('event_id')
                ->toArray();
        } elseif (method_exists(auth()->user(), 'registrations')) {
            $userRegisteredIds = auth()->user()->registrations()
                ->where('status', '!=', 'cancelled')
                ->pluck('event_id')
                ->toArray();
        } elseif (\Illuminate\Support\Facades\Schema::hasTable('event_registrations')) {
            $userRegisteredIds = \Illuminate\Support\Facades\DB::table('event_registrations')
                ->where('user_id', auth()->id())
                ->where('status', '!=', 'cancelled')
                ->pluck('event_id')
                ->toArray();
        } elseif (\Illuminate\Support\Facades\Schema::hasTable('registrations')) {
            $userRegisteredIds = \Illuminate\Support\Facades\DB::table('registrations')
                ->where('user_id', auth()->id())
                ->where('status', '!=', 'cancelled')
                ->pluck('event_id')
                ->toArray();
        }
    }
@endphp

<!-- BANNER INFO KODE DISKON AKTIF -->
<div class="col-12 ek-motion">
    <div class="ek-glass-card rounded-4 p-3 p-md-4 mb-2 d-flex flex-wrap align-items-center justify-content-between gap-3"
         style="background: linear-gradient(135deg, rgba(43, 15, 107, 0.96), rgba(109, 63, 224, 0.92)); color: #fff;">
        <div class="d-flex align-items-center gap-3">
            <span class="badge bg-warning text-dark rounded-pill px-3 py-2 fw-bold">
                <i class="bi bi-tag-fill me-1"></i> PROMO TIKET
            </span>
            <div class="small">
                Gunakan kode promo saat checkout tiket:
                <strong class="text-warning font-monospace">KAMPUS20</strong> (Diskon 20%),
                <strong class="text-warning font-monospace">MHS10</strong> (Diskon 10%), atau
                <strong class="text-warning font-monospace">HEMAT5K</strong> (Potongan Rp 5.000).
            </div>
        </div>
    </div>
</div>

@forelse($events as $idx => $event)
    @php
        $stubColor = $stubColors[($event->category_id ?? $idx) % count($stubColors)];
        $quota = max(1, (int) $event->quota);
        $registered = (int) $event->registration_count;
        $remaining = max(0, $quota - $registered);
        $pctUsed = min(100, round(($registered / $quota) * 100));
        $pctRemaining = ($remaining / $quota) * 100;
        $isLowQuota = $remaining > 0 && $pctRemaining < 15;
        $isFull = $remaining <= 0;
        $isRegistered = in_array($event->id, $userRegisteredIds);
        $delayClass = 'ek-delay-' . (($idx % 4) + 1);
        $ticketPrice = (int) ($event->price ?? 25000);
    @endphp

    <div class="col-12 col-lg-6 ek-motion {{ $delayClass }}">
        <article class="ek-ticket-card h-100">
            <!-- SISI KIRI: STUB TANGGAL -->
            <div class="ek-ticket-stub" style="--stub-color: {{ $stubColor }};">
                <div>
                    <div class="ek-ticket-stub-day">{{ $event->event_date->format('d') }}</div>
                    <div class="ek-ticket-stub-month">{{ $event->event_date->translatedFormat('M Y') }}</div>
                </div>
                <div class="mt-sm-3 small fw-semibold opacity-75">
                    {{ \Carbon\Carbon::parse($event->start_time)->format('H:i') }} WIB
                </div>
            </div>

            <!-- SISI KANAN: ISI TIKET + DESKRIPSI + HARGA -->
            <div class="ek-ticket-body">
                <div>
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <span class="ek-ticket-badge" style="color: {{ $stubColor }}; background: rgba(109, 63, 224, 0.08);">
                            <i class="bi bi-bookmark-star-fill"></i> {{ $event->category->name ?? 'Event Kampus' }}
                        </span>
                        <div class="d-flex align-items-center gap-1">
                            <span class="badge bg-warning text-dark rounded-pill px-2 py-1 fw-bold" style="font-size: 0.7rem;">
                                Diskon s/d 20%
                            </span>
                            <span class="badge rounded-pill px-3 py-1 text-white fw-bold" style="background: var(--deep);">
                                Rp {{ number_format($ticketPrice, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <h5 class="fw-bold mb-1">
                        <a href="{{ route('events.show', $event->slug) }}" class="text-decoration-none" style="color: var(--ink);">
                            {{ $event->title }}
                        </a>
                    </h5>

                    @if(!empty($event->description))
                        <p class="small text-ek-muted mb-2" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.5;">
                            {{ \Illuminate\Support\Str::limit(strip_tags($event->description), 120) }}
                        </p>
                    @endif

                    <div class="small text-ek-muted mb-3">
                        <i class="bi bi-geo-alt-fill text-ek-orange me-1"></i>
                        {{ $event->venue->name ?? 'Lokasi Kampus' }}
                        <span class="mx-1">•</span>
                        <i class="bi bi-building me-1"></i>{{ $event->organizer->organization ?? $event->organizer->name }}
                    </div>
                </div>

                <div>
                    <!-- BAR KUOTA -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center small mb-1">
                            <span class="fw-semibold">Terisi: {{ $registered }} / {{ $quota }}</span>
                            @if($isFull)
                                <span class="badge bg-danger rounded-pill">Kuota Penuh</span>
                            @elseif($isLowQuota)
                                <span class="badge rounded-pill text-white" style="background: var(--orange);">
                                    <i class="bi bi-fire me-1"></i>Sisa {{ $remaining }} tiket
                                </span>
                            @else
                                <span class="text-ek-muted fw-semibold">Sisa {{ $remaining }} kursi</span>
                            @endif
                        </div>
                        <div class="progress rounded-pill" style="height: 8px; background: rgba(109, 63, 224, 0.14);">
                            <div class="progress-bar rounded-pill"
                                 role="progressbar"
                                 style="width: {{ $pctUsed }}%; background: {{ $isLowQuota || $isFull ? 'var(--orange)' : 'var(--violet)' }};"
                                 aria-valuenow="{{ $pctUsed }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>

                    <!-- TOMBOL AKSI -->
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('events.show', $event->slug) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-semibold">
                            Detail
                        </a>

                        @if($isRegistered)
                            <a href="{{ route('student.my-events') }}" class="btn btn-sm btn-success rounded-pill px-4 fw-semibold ms-auto">
                                <i class="bi bi-check-circle-fill me-1"></i> Lunas & Terdaftar
                            </a>
                        @elseif($isFull)
                            <button type="button" class="btn btn-sm btn-secondary rounded-pill px-4 ms-auto" disabled>
                                Penuh
                            </button>
                        @else
                            <a href="{{ route('events.show', $event->slug) }}" class="btn btn-sm btn-ek-glossy rounded-pill px-4 ms-auto">
                                Beli & Pakai Diskon <i class="bi bi-tag-fill"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </article>
    </div>
@empty
    <div class="col-12 ek-motion is-visible">
        <div class="ek-glass-card rounded-4 p-5 text-center">
            <i class="bi bi-ticket-perforated display-4 text-ek-violet"></i>
            <h5 class="fw-bold mt-3">Tidak Ada Tiket Event Ditemukan</h5>
            <p class="small text-ek-muted mb-3">Coba ubah kata kunci pencarian atau pilih kategori acara lainnya.</p>
            <button type="button" id="resetHeroFilterBtn" class="btn btn-ek-glossy rounded-pill px-4">
                Reset Filter
            </button>
        </div>
    </div>
@endforelse