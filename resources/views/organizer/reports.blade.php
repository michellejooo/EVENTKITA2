@extends('layouts.app')

@section('title', 'Laporan Tiket & Pembayaran Panitia — EVENT.KITA')

@section('content')
<div class="container py-4 py-lg-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 ek-motion">
        <div>
            <h3 class="fw-extrabold mb-1">Laporan Tiket & Pembayaran</h3>
            <p class="small text-ek-muted mb-0">Rekapitulasi transaksi tiket mahasiswa, potongan diskon, dan pendapatan bersih panitia.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('organizer.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-4 btn-sm fw-semibold">Kembali</a>
            <button type="button" onclick="window.print()" class="btn btn-ek-glossy rounded-pill px-4 btn-sm">Cetak Laporan</button>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4 ek-motion ek-delay-1">
            <div class="ek-glass-card rounded-4 p-4">
                <div class="small text-ek-muted">Total Harga Awal (Bruto)</div>
                <div class="h4 fw-extrabold mt-1">Rp {{ number_format($totalGross, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-md-4 ek-motion ek-delay-2">
            <div class="ek-glass-card rounded-4 p-4">
                <div class="small text-ek-muted">Total Potongan Diskon</div>
                <div class="h4 fw-extrabold text-success mt-1">- Rp {{ number_format($totalDiscount, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-md-4 ek-motion ek-delay-3">
            <div class="ek-glass-card rounded-4 p-4">
                <div class="small text-ek-muted">Pendapatan Bersih (Lunas)</div>
                <div class="h4 fw-extrabold text-ek-orange mt-1">Rp {{ number_format($totalNet, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <div class="ek-glass-card rounded-4 p-4 ek-motion ek-delay-2">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr class="small text-ek-muted">
                        <th>Kode Tiket</th>
                        <th>Mahasiswa</th>
                        <th>Event</th>
                        <th>Metode Bayar</th>
                        <th>Diskon</th>
                        <th class="text-end">Total Dibayar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $trx)
                        <tr>
                            <td class="font-monospace fw-bold text-ek-violet">{{ $trx->registration_code }}</td>
                            <td>
                                <div class="fw-semibold">{{ $trx->user->name ?? '-' }}</div>
                                <div class="small text-ek-muted">{{ $trx->user->email ?? '' }}</div>
                            </td>
                            <td class="small fw-semibold">{{ $trx->event->title ?? '-' }}</td>
                            <td class="small">{{ $trx->payment_method ?? 'QRIS' }}</td>
                            <td class="small text-success">
                                @if(($trx->discount_amount ?? 0) > 0)
                                    -{{ number_format($trx->discount_amount, 0, ',', '.') }} ({{ $trx->discount_code }})
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-end fw-bold text-ek-deep">Rp {{ number_format($trx->amount_paid ?? 0, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-ek-muted">Belum ada transaksi pembayaran tiket.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection