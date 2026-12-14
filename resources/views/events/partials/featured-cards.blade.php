@php
    $fallbackPosters = [
        'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1515187029135-18ee286d815b?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1505373877841-8d25f7d46678?auto=format&fit=crop&w=900&q=80',
    ];
@endphp

@forelse($events as $idx => $event)
    @php
        $posterUrl = $event->poster
            ? asset('storage/' . $event->poster)
            : $fallbackPosters[$idx % count($fallbackPosters)];
        $remaining = max(0, $event->quota - $event->registration_count);
        $delayClass = 'reveal-delay-' . (($idx % 3) + 1);
    @endphp
    <div class="col-md-6 col-lg-4 reveal-on-scroll {{ $delayClass }}">
        <div class="card card-event h-100 shadow-sm">
            <div class="card-event-poster-wrap">
                <img src="{{ $posterUrl }}" alt="{{ $event->title }}">
                <span class="badge bg-white text-ek-primary rounded-pill px-3 py-2 fw-semibold position-absolute top-0 start-0 m-3 shadow-sm">
                    {{ $event->category->name ?? 'Event Kampus' }}
                </span>
                <span class="badge rounded-pill px-3 py-2 text-white fw-semibold position-absolute bottom-0 end-0 m-3 shadow-sm" style="background-color: var(--ek-accent);">
                    <i class="bi bi-calendar3 me-1"></i> {{ $event->event_date->format('d M Y') }}
                </span>
            </div>

            <div class="card-body d-flex flex-column p-4">
                <div class="small fw-semibold text-ek-violet mb-1">
                    <i class="bi bi-building me-1"></i> {{ $event->organizer->organization ?? $event->organizer->name }}
                </div>
                <h5 class="fw-bold mb-3" style="color: var(--ek-dark-text);">{{ $event->title }}</h5>

                <div class="mt-auto">
                    <div class="d-flex flex-column gap-2 small text-ek-secondary mb-3 pb-3 border-bottom">
                        <div>
                            <i class="bi bi-geo-alt-fill text-ek-primary me-2"></i>
                            <span>{{ $event->venue->name ?? '-' }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span>
                                <i class="bi bi-people-fill text-ek-primary me-2"></i>
                                Kuota: <strong>{{ $event->registration_count }} / {{ $event->quota }}</strong>
                            </span>
                            <span class="badge {{ $remaining > 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} rounded-pill">
                                {{ $remaining > 0 ? "Sisa {$remaining}" : 'Penuh' }}
                            </span>
                        </div>
                    </div>

                    <a href="{{ route('events.show', $event->slug) }}" class="btn btn-ek-primary w-100 rounded-pill py-2">
                        View Details <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="col-12 reveal-on-scroll is-visible">
        <div class="bg-white rounded-4 p-5 text-center border shadow-sm">
            <i class="bi bi-calendar2-x display-4 text-ek-violet"></i>
            <h5 class="fw-bold mt-3" style="color: var(--ek-dark-text);">Belum Ada Event yang Ditemukan</h5>
            <p class="text-ek-secondary small mb-3">Tidak ada kegiatan kampus yang sesuai dengan kriteria pencarian Anda saat ini.</p>
            <button type="button" id="resetHeroFilterBtn" class="btn btn-outline-ek-primary rounded-pill px-4">
                Tampilkan Semua Event
            </button>
        </div>
    </div>
@endforelse