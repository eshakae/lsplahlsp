<!DOCTYPE html>
<html>

<head>
    <title>Dashboard User</title>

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
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
        }

        nav a {
            margin-left: 12px;
            text-decoration: none;
            color: #2563eb;
            font-weight: 500;
        }

        nav a:hover {
            text-decoration: underline;
        }

        /* GRID */
        .grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        /* CARD */
        .card {
            background: white;
            padding: 18px;
            border-radius: 14px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
            transition: 0.2s;
        }

        .card:hover {
            transform: translateY(-3px);
        }

        .title {
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 8px;
        }

        .row {
            font-size: 14px;
            margin-bottom: 6px;
            color: #475569;
        }

        .price {
            font-weight: 700;
            color: #16a34a;
            margin-top: 8px;
        }

        .seat {
            font-size: 13px;
            color: #64748b;
        }

        /* BUTTON */
        .btn {
            display: inline-block;
            margin-top: 12px;
            padding: 10px 14px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            text-align: center;
            width: 100%;
        }

        .btn:hover {
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.25);
        }

        /* EMPTY */
        .empty {
            text-align: center;
            padding: 40px;
            color: #64748b;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .grid {
                grid-template-columns: 1fr;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="header">
            <h2>Selamat Datang, {{ auth()->user()->name }}</h2>

            <nav>
                <a href="/history">Riwayat</a>
                <a href="/logout">Logout</a>
            </nav>
        </div>

        <h3>Jadwal Penerbangan Tersedia</h3>

        @php
            $logos = [
                'garuda indonesia' => asset('image/GarudaIndonesia.png'),
                'lion air' => asset('image/LionAir.png'),
                'citilink' => asset('image/Citilink.png'),
                'airasia' => asset('image/AirAsia.png'),
                'batik air' => asset('image/BatikAir.png'),
                'default' => asset('image/Default.png'),
            ];
        @endphp

        @if ($schedules->isEmpty())
            <div class="empty">
                Maaf, saat ini tidak ada jadwal penerbangan yang tersedia.
            </div>
        @else
            <div class="grid">

                @foreach ($schedules as $item)
                    @php
                        $key = strtolower($item->plane_name);

                        if (str_contains($key, 'batik')) {
                            $key = 'batik air';
                        } elseif (str_contains($key, 'lion')) {
                            $key = 'lion air';
                        } elseif (str_contains($key, 'citilink')) {
                            $key = 'citilink';
                        } elseif (str_contains($key, 'airasia')) {
                            $key = 'airasia';
                        } elseif (str_contains($key, 'garuda')) {
                            $key = 'garuda indonesia';
                        } else {
                            $key = 'default';
                        }
                    @endphp

                    <div class="card">

                        <!-- LOGO + TITLE -->
                        <div style="display:flex; align-items:center; gap:10px; margin-bottom:8px;">
                            <img src="{{ $logos[$key] }}" style="width:40px; height:40px; object-fit:contain;">

                            <div class="title" style="margin:0;">
                             {{ $item->plane_name }}
                            </div>
                        </div>

                        <div class="row">
                            {{ $item->origin }} → {{ $item->destination }}
                        </div>

                        <div class="row">
                            🕒 {{ $item->departure }}
                        </div>

                        <div class="price">
                            Rp {{ number_format($item->price) }}
                        </div>

                        <div class="seat">
                            Sisa kursi: {{ $item->stock }}
                        </div>

                        <a class="btn" href="/booking/{{ $item->id }}">
                            Pesan Tiket
                        </a>

                    </div>
                @endforeach

            </div>

        @endif

    </div>

</body>

</html>
