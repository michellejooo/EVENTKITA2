<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Pembayaran Tiket</title>
</head>
<body style="font-family: Arial, sans-serif; background: #F4F1FF; padding: 24px; color: #1B1233;">
    <div style="max-width: 560px; margin: 0 auto; background: #FFFFFF; border-radius: 16px; overflow: hidden; border: 1px solid #E5DEFF;">
        <div style="background: linear-gradient(135deg, #2B0F6B, #6D3FE0); color: #FFFFFF; padding: 24px;">
            <h2 style="margin: 0;">EVENT<span style="color: #FF844B;">.</span>KITA</h2>
            <p style="margin: 6px 0 0; font-size: 13px; opacity: 0.85;">Bukti Pembayaran & E-Tiket Resmi</p>
        </div>
        <div style="padding: 24px;">
            <p>Halo <strong>{{ $registration->user->name ?? 'Mahasiswa' }}</strong>,</p>
            <p>Pembayaran tiket Anda telah dikonfirmasi. Berikut rincian transaksi Anda:</p>

            <table style="width: 100%; border-collapse: collapse; font-size: 14px; margin: 16px 0;">
                <tr>
                    <td style="padding: 8px 0; color: #5E547A;">Kode Tiket</td>
                    <td style="padding: 8px 0; font-weight: bold; text-align: right;">{{ $registration->registration_code }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #5E547A;">Nama Event</td>
                    <td style="padding: 8px 0; font-weight: bold; text-align: right;">{{ $registration->event->title ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #5E547A;">Metode Pembayaran</td>
                    <td style="padding: 8px 0; text-align: right;">{{ $registration->payment_method ?? 'QRIS' }}</td>
                </tr>
                @if(($registration->discount_amount ?? 0) > 0)
                <tr>
                    <td style="padding: 8px 0; color: #059669;">Diskon ({{ $registration->discount_code }})</td>
                    <td style="padding: 8px 0; color: #059669; text-align: right;">- Rp {{ number_format($registration->discount_amount, 0, ',', '.') }}</td>
                </tr>
                @endif
                <tr style="border-top: 2px dashed #E5DEFF;">
                    <td style="padding: 12px 0; font-weight: bold;">Total Dibayar (LUNAS)</td>
                    <td style="padding: 12px 0; font-weight: bold; color: #FF6B2C; text-align: right;">
                        Rp {{ number_format($registration->amount_paid ?? 0, 0, ',', '.') }}
                    </td>
                </tr>
            </table>

            <p style="font-size: 13px; color: #5E547A;">Silakan buka Dashboard Mahasiswa di aplikasi EVENT.KITA untuk menampilkan QR Code E-Tiket saat check-in di lokasi.</p>
        </div>
    </div>
</body>
</html>