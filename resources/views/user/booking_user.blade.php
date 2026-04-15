<!DOCTYPE html>
<html>

<head>
    <title>Detail Pemesanan</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: #f1f5f9;
            margin: 0;
            color: #0f172a;
        }

        .container {
            max-width: 850px;
            margin: 50px auto;
            padding: 20px;
        }

        /* HEADER */
        .header {
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
            font-size: 24px;
        }

        .header a {
            display: inline-block;
            margin-top: 8px;
            color: #2563eb;
            text-decoration: none;
            font-weight: 500;
        }

        .header a:hover {
            text-decoration: underline;
        }

        /* CARD */
        .card {
            background: #fff;
            padding: 24px;
            border-radius: 14px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
        }

        /* GRID */
        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-top: 15px;
        }

        .item {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 12px;
            border-radius: 10px;
        }

        .item strong {
            display: block;
            font-size: 12px;
            color: #64748b;
            margin-bottom: 4px;
        }

        /* STATUS BADGE */
        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }

        .pending {
            background: #fef3c7;
            color: #b45309;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .failed {
            background: #fee2e2;
            color: #991b1b;
        }

        /* IMAGE */
        .proof {
            margin-top: 15px;
            border-radius: 10px;
            max-width: 100%;
            border: 1px solid #e2e8f0;
        }

        /* DIVIDER */
        hr {
            border: none;
            border-top: 1px solid #e2e8f0;
            margin: 20px 0;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="header">
            <h2>Detail Pemesanan</h2>
            <a href="/history">← Kembali ke Riwayat</a>
        </div>

        <div class="card">

            <div class="grid">
                <div class="item">
                    <strong>Nama Pesawat</strong>
                    {{ $booking->schedule->plane_name }}
                </div>

                <div class="item">
                    <strong>Rute</strong>
                    {{ $booking->schedule->origin }} → {{ $booking->schedule->destination }}
                </div>

                <div class="item">
                    <strong>Waktu Berangkat</strong>
                    {{ $booking->schedule->departure }}
                </div>

                <div class="item">
                    <strong>Jumlah Kursi</strong>
                    {{ $booking->total_seats }}
                </div>

                <div class="item">
                    <strong>Total Harga</strong>
                    Rp {{ number_format($booking->total_price) }}
                </div>

                <div class="item">
                    <strong>Status Pembayaran</strong>

                    @if ($booking->payment_status == 'pending')
                        <span class="badge pending">Pending</span>
                    @elseif($booking->payment_status == 'success')
                        <span class="badge success">Success</span>
                    @else
                        <span class="badge failed">Failed</span>
                    @endif
                </div>

                <div class="item">
                    <strong>Metode Pembayaran</strong>
                    {{ $booking->payment_method }}
                </div>
            </div>

            @if ($booking->payment_proof)
                <hr>
                <strong>Bukti Pembayaran</strong><br><br>
                <img class="proof" src="{{ asset('uploads/' . $booking->payment_proof) }}">
            @endif

        </div>

    </div>

</body>

</html>
