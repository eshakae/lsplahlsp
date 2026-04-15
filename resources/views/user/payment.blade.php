<!DOCTYPE html>
<html>

<head>
    <title>Pembayaran</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }

        body {
            margin: 0;
            background: #f1f5f9;
            color: #0f172a;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
            font-size: 26px;
        }

        .card {
            background: white;
            padding: 24px;
            border-radius: 14px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
        }

        .summary {
            background: #eff6ff;
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .summary p {
            margin: 6px 0;
            font-size: 14px;
        }

        .total {
            font-size: 18px;
            font-weight: 700;
            color: #16a34a;
        }

        .payment-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }

        .payment-option {
            border: 2px solid #e2e8f0;
            padding: 12px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            transition: 0.2s;
            background: #fff;
        }

        .payment-option:hover {
            border-color: #2563eb;
            transform: translateY(-2px);
        }

        .payment-option input {
            display: none;
        }

        .payment-option img {
            width: 40px;
            height: 40px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .payment-option span {
            font-weight: 600;
            font-size: 14px;
        }

        input[type="file"] {
            width: 100%;
            padding: 12px;
            margin-top: 6px;
            margin-bottom: 16px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
        }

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
        }

        @media (max-width: 768px) {
            .payment-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h2>Checkout Pembayaran</h2>
    </div>

    <div class="card">

        <div class="summary">
            <p><strong>Pesawat:</strong> {{ $booking->schedule->plane_name }}</p>
            <p><strong>Rute:</strong> {{ $booking->schedule->origin }} → {{ $booking->schedule->destination }}</p>
            <p><strong>Total Kursi:</strong> {{ $booking->total_seats }}</p>
            <p class="total">Total Bayar: Rp {{ number_format($booking->total_price) }}</p>
        </div>

        <form action="/booking/payment/{{ $booking->id }}" method="POST" enctype="multipart/form-data">
            @csrf

            <label>Pilih Metode Pembayaran</label>

            <div class="payment-grid">

                <label class="payment-option">
                    <input type="radio" name="payment_method" value="BCA" required>
                    <img src="{{ asset('image/BCA.png') }}" alt="BCA"
                         onerror="this.src='https://via.placeholder.com/40'">
                    <span>BCA</span>
                </label>

                <label class="payment-option">
                    <input type="radio" name="payment_method" value="Mandiri">
                    <img src="{{ asset('image/Mandiri.png') }}" alt="Mandiri"
                         onerror="this.src='https://via.placeholder.com/40'">
                    <span>Mandiri</span>
                </label>

                <label class="payment-option">
                    <input type="radio" name="payment_method" value="BRI">
                    <img src="{{ asset('image/BRI.png') }}" alt="BRI"
                         onerror="this.src='https://via.placeholder.com/40'">
                    <span>BRI</span>
                </label>

                <label class="payment-option">
                    <input type="radio" name="payment_method" value="DANA">
                    <img src="{{ asset('image/DANA.png') }}" alt="DANA"
                         onerror="this.src='https://via.placeholder.com/40'">
                    <span>DANA</span>
                </label>

                <label class="payment-option">
                    <input type="radio" name="payment_method" value="OVO">
                    <img src="{{ asset('image/OVO.png') }}" alt="OVO"
                         onerror="this.src='https://via.placeholder.com/40'">
                    <span>OVO</span>
                </label>

                <label class="payment-option">
                    <input type="radio" name="payment_method" value="QRIS">
                    <img src="{{ asset('image/QRIS.png') }}" alt="QRIS"
                         onerror="this.src='https://via.placeholder.com/40'">
                    <span>QRIS</span>
                </label>

            </div>

            <label>Upload Bukti Pembayaran</label>
            <input type="file" name="payment_proof" required>

            <button type="submit">Konfirmasi & Bayar</button>

        </form>

    </div>
</div>

</body>
</html>