<!DOCTYPE html>
<html>

<head>
    <title>Konfirmasi Pemesanan</title>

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

        /* CONTAINER */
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
            background: #ffffff;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 12px;
            color: #334155;
        }

        /* GRID INFO */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .info-item {
            background: #f8fafc;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
        }

        .info-item strong {
            display: block;
            font-size: 12px;
            color: #64748b;
            margin-bottom: 4px;
        }

        /* FORM */
        label {
            font-weight: 600;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-top: 6px;
            margin-bottom: 16px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            outline: none;
            transition: 0.2s;
        }

        input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        /* TOTAL BOX */
        .total-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #eff6ff;
            padding: 14px;
            border-radius: 10px;
            margin-bottom: 16px;
            font-weight: 600;
        }

        /* BUTTON */
        button {
            width: 100%;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.25);
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .info-grid {
                grid-template-columns: 1fr;
            }

            .container {
                margin: 20px auto;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="header">
            <h2>Konfirmasi Pemesanan Tiket</h2>
            <a href="/dashboard">← Kembali ke Jadwal</a>
        </div>

        <!-- RINCIAN -->
        <div class="card">
            <div class="section-title">Rincian Penerbangan</div>

            <div class="info-grid">
                <div class="info-item">
                    <strong>Nama Pesawat</strong>
                    {{ $schedule->plane_name }}
                </div>

                <div class="info-item">
                    <strong>Rute</strong>
                    {{ $schedule->origin }} → {{ $schedule->destination }}
                </div>

                <div class="info-item">
                    <strong>Waktu Berangkat</strong>
                    {{ $schedule->departure }}
                </div>

                <div class="info-item">
                    <strong>Harga per Kursi</strong>
                    Rp {{ number_format($schedule->price) }}
                </div>

                <div class="info-item">
                    <strong>Stok Tersedia</strong>
                    {{ $schedule->stock }} kursi
                </div>
            </div>
        </div>

        <!-- FORM -->
        <div class="card">
            <div class="section-title">Detail Pemesanan</div>

            <form action="/booking/order/{{ $schedule->id }}" method="POST">
                @csrf

                <label>Jumlah Kursi</label>
                <input type="number" name="total_seats" min="1" max="{{ $schedule->stock }}" required
                    id="input_kursi">

                <div class="total-box">
                    <span>Total Harga</span>
                    <span id="total_harga">Rp 0</span>
                </div>

                <button type="submit">Lanjut ke Pembayaran</button>
            </form>
        </div>

    </div>

    <script>
        const inputKursi = document.getElementById('input_kursi');
        const displayTotal = document.getElementById('total_harga');
        const hargaSatuan = {{ $schedule->price }};

        inputKursi.addEventListener('input', function() {
            const jumlah = parseInt(inputKursi.value) || 0;
            const total = jumlah * hargaSatuan;

            displayTotal.innerText = "Rp " + total.toLocaleString('id-ID');
        });
    </script>

</body>

</html>
