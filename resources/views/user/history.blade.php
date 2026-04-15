<!DOCTYPE html>
<html>

<head>
    <title>Riwayat Pemesanan</title>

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
            max-width: 1100px;
            margin: 40px auto;
            padding: 20px;
        }

        /* HEADER */
        .header {
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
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

        /* LIST */
        .list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .card {
            background: white;
            padding: 18px;
            border-radius: 14px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
            transition: 0.2s;
        }

        .card:hover {
            transform: translateY(-2px);
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .title {
            font-weight: 700;
            font-size: 15px;
        }

        .sub {
            font-size: 13px;
            color: #64748b;
            margin-top: 4px;
        }

        .info {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 10px;
            font-size: 13px;
            color: #475569;
        }

        /* BADGE STATUS */
        .badge {
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }

        .pending {
            background: #fef3c7;
            color: #b45309;
        }

        .approved {
            background: #dcfce7;
            color: #166534;
        }

        .rejected {
            background: #fee2e2;
            color: #991b1b;
        }

        /* BUTTON */
        .btn {
            display: inline-block;
            margin-top: 12px;
            padding: 8px 12px;
            background: #2563eb;
            color: white;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        /* EMPTY */
        .empty {
            text-align: center;
            padding: 50px;
            color: #64748b;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .top {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="header">
            <h2>Riwayat Pemesanan Tiket Anda</h2>
            <a href="/dashboard">← Kembali ke Dashboard</a>
        </div>

        @if ($orders->isEmpty())

            <div class="empty">
                <h3>Belum ada riwayat pemesanan</h3>
                <p>Silakan lakukan pemesanan tiket terlebih dahulu.</p>
            </div>
        @else
            <div class="list">

                @foreach ($orders as $item)
                    <div class="card">

                        <div class="top">

                            <div>
                                <div class="title">
                                    ✈️ {{ $item->schedule->plane_name }}
                                </div>

                                <div class="sub">
                                    {{ $item->schedule->origin }} → {{ $item->schedule->destination }}
                                </div>
                            </div>

                            <div>
                                @if ($item->payment_status == 'pending')
                                    <span class="badge pending">Menunggu</span>
                                @elseif ($item->payment_status == 'approved')
                                    <span class="badge approved">Disetujui</span>
                                @else
                                    <span class="badge rejected">Ditolak</span>
                                @endif
                            </div>

                        </div>

                        <div class="info">
                            <div>🎟️ Kursi: {{ $item->total_seats }}</div>
                            <div>💰 Rp {{ number_format($item->total_price) }}</div>
                            <div>📅 {{ $item->created_at->format('d M Y') }}</div>
                        </div>

                        <a class="btn" href="/booking/detail/{{ $item->id }}">
                            Lihat Detail
                        </a>

                    </div>
                @endforeach

            </div>

        @endif

    </div>

</body>

</html>
