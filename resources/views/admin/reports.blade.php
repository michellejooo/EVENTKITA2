@extends('layouts.dashboard')

@section('title', 'Laporan Tiket Pembayaran & LPJ — EVENT.KITA')
@section('role_label', 'PORTAL ADMINISTRATOR')
@section('page_title', 'Laporan Tiket Pembayaran & LPJ')

@section('sidebar_menu')
    @include('admin.sidebar')
@endsection

@section('content')
@if(session('success'))
    <div class="alert alert-success rounded-4 border-0 shadow-sm mb-4 ek-motion is-visible">
        <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
    </div>
@endif

<!-- STATISTIK KEUANGAN TIKET -->
<div class="row g-3 g-lg-4 mb-4">
    <div class="col-md-4 ek-motion ek-delay-1">
        <div class="ek-glass-card rounded-4 p-4 h-100">
            <div class="small text-ek-muted fw-semibold mb-1">Total Nilai Tiket (Bruto)</div>
            <div class="h3 fw-extrabold text-ek-deep mb-0">Rp {{ number_format($totalGross ?? 0, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-md-4 ek-motion ek-delay-2">
        <div class="ek-glass-card rounded-4 p-4 h-100">
            <div class="small text-ek-muted fw-semibold mb-1">Total Potongan Diskon</div>
            <div class="h3 fw-extrabold text-success mb-0">- Rp {{ number_format($totalDiscount ?? 0, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-md-4 ek-motion ek-delay-3">
        <div class="ek-glass-card rounded-4 p-4 h-100">
            <div class="small text-ek-muted fw-semibold mb-1">Total Dana Masuk (Lunas)</div>
            <div class="h3 fw-extrabold text-ek-orange mb-0">Rp {{ number_format($totalNet ?? 0, 0, ',', '.') }}</div>
        </div>
    </div>
</div>

<!-- LAPORAN TRANSAKSI TIKET PEMBAYARAN -->
<div class="ek-glass-card rounded-4 p-4 mb-4 ek-motion ek-delay-1">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h5 class="fw-bold mb-0"><i class="bi bi-receipt-cutoff text-ek-violet me-1"></i> Laporan Transaksi Tiket & Pembayaran</h5>
            <span class="small text-ek-muted">Rekapitulasi pembelian tiket, diskon promo, dan metode pembayaran seluruh event</span>
        </div>
        <button type="button" onclick="window.print()" class="btn btn-sm btn-ek-glossy rounded-pill px-4 d-print-none">
            <i class="bi bi-printer-fill me-1"></i> Cetak Laporan
        </button>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr class="small text-ek-muted">
                    <th>Kode Tiket</th>
                    <th>Peserta</th>
                    <th>Event & Panitia</th>
                    <th>Metode Bayar</th>
                    <th>Diskon</th>
                    <th class="text-end">Total Dibayar</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse($transactions ?? [] as $trx)
                    <tr>
                        <td class="font-monospace fw-bold text-ek-violet">{{ $trx->registration_code }}</td>
                        <td>
                            <div class="fw-semibold">{{ $trx->user->name ?? '-' }}</div>
                            <div class="text-ek-muted">{{ $trx->user->nim ?? $trx->user->email ?? '' }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $trx->event->title ?? '-' }}</div>
                            <div class="text-ek-muted">{{ $trx->event->organizer->organization ?? $trx->event->organizer->name ?? '' }}</div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border rounded-pill px-3">
                                {{ $trx->payment_method ?? 'QRIS (Instant)' }}
                            </span>
                        </td>
                        <td class="text-success fw-semibold">
                            @if(($trx->discount_amount ?? 0) > 0)
                                -Rp {{ number_format($trx->discount_amount, 0, ',', '.') }} ({{ $trx->discount_code }})
                            @else
                                <span class="text-ek-muted">-</span>
                            @endif
                        </td>
                        <td class="text-end fw-bold text-ek-deep">
                            Rp {{ number_format($trx->amount_paid ?? 0, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-ek-muted">Belum ada transaksi pembayaran tiket tercatat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- REVIEW LAPORAN PERTANGGUNGJAWABAN (LPJ) PANITIA -->
<div class="ek-glass-card rounded-4 p-4 ek-motion ek-delay-2">
    <div class="mb-3">
        <h5 class="fw-bold mb-0"><i class="bi bi-file-earmark-check-fill text-ek-orange me-1"></i> Review Laporan Pertanggungjawaban (LPJ)</h5>
        <span class="small text-ek-muted">Verifikasi dokumen LPJ kegiatan yang dikirimkan oleh masing-masing panitia</span>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr class="small text-ek-muted">
                    <th>Event & Judul LPJ</th>
                    <th>Panitia</th>
                    <th>Hadir Aktual</th>
                    <th>Lampiran</th>
                    <th>Status</th>
                    <th class="text-end">Verifikasi Admin</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse($reports ?? [] as $rep)
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $rep->title }}</div>
                            <div class="text-ek-muted">{{ $rep->event->title ?? '-' }}</div>
                        </td>
                        <td>{{ $rep->organizer->organization ?? $rep->organizer->name }}</td>
                        <td>{{ $rep->participant_count }} Peserta</td>
                        <td>
                            @if($rep->report_file)
                                <a href="{{ asset('storage/' . $rep->report_file) }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                    Unduh LPJ
                                </a>
                            @else
                                <span class="text-ek-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $rep->status === 'verified' ? 'bg-success' : 'bg-warning text-dark' }} rounded-pill px-3">
                                {{ strtoupper($rep->status) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('admin.reports.review', $rep->id) }}" class="d-inline-flex gap-1">
                                @csrf
                                @method('PATCH')
                                <button type="submit" name="status" value="verified" class="btn btn-sm btn-success rounded-pill px-3">Verifikasi</button>
                                <button type="submit" name="status" value="revision" class="btn btn-sm btn-outline-warning rounded-pill px-3">Minta Revisi</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-ek-muted">Belum ada laporan LPJ yang dikirimkan panitia.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection