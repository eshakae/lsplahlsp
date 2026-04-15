<!DOCTYPE html>
<html>

<head>
    <title>Dashboard Admin</title>

    <style>
        :root {
            --bg: #f6f8fc;
            --card: #ffffff;
            --text: #0f172a;
            --muted: #64748b;
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --border: #e2e8f0;
            --shadow: 0 10px 30px rgba(2, 6, 23, 0.08);
        }

        * {
            box-sizing: border-box;
            font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        nav {
            background: #0f172a;
            padding: 14px 20px;
            border-radius: 14px;
            display: flex;
            gap: 16px;
            align-items: center;
            margin-bottom: 25px;
        }

        nav a {
            color: #fff;
            text-decoration: none;
            opacity: .85;
        }

        nav a:hover {
            opacity: 1;
        }

        .card {
            background: var(--card);
            border-radius: 16px;
            padding: 20px;
            box-shadow: var(--shadow);
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th {
            background: #0f172a;
            color: white;
            text-align: left;
            padding: 14px;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid var(--border);
        }

        tr:hover {
            background: #f8fafc;
        }

        .airline {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .airline img {
            width: 38px;
            height: 38px;
            object-fit: contain;
        }

        .badge {
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }

        .pending {
            background: #fff7ed;
            color: #c2410c;
        }

        .approved {
            background: #ecfdf5;
            color: #047857;
        }

        .rejected {
            background: #fef2f2;
            color: #b91c1c;
        }

        a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="container">

        <h2>Panel Admin - Manajemen E-Ticket ✈️</h2>

        <nav>
            <strong style="color:white;">Menu:</strong>
            <a href="/admin/schedules/create">Tambah Jadwal</a>
            <a href="/logout">Logout</a>
        </nav>

        <!-- ================= LOGO MAP ================= -->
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

        <!-- ================= SCHEDULE ================= -->
        <div class="card">
            <h3>1. Daftar Jadwal Pesawat</h3>

            <table>
                <tr>
                    <th>Pesawat</th>
                    <th>Rute</th>
                    <th>Keberangkatan</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>

                @foreach ($schedules as $s)
                    @php
                        $key = strtolower(trim($s->plane_name));

                        // fallback smart (keyword detection)
                        if (str_contains($key, 'lion')) {
                            $key = 'lion air';
                        } elseif (str_contains($key, 'citilink')) {
                            $key = 'citilink';
                        } elseif (str_contains($key, 'airasia')) {
                            $key = 'airasia';
                        } elseif (str_contains($key, 'batik')) {
                            $key = 'batik air';
                        } else {
                            $key = 'garuda indonesia';
                        }
                    @endphp

                    <tr>
                        <td>
                            <div class="airline">
                                <img src="{{ $logos[$key] }}">
                                <span>{{ $s->plane_name }}</span>
                            </div>
                        </td>

                        <td>{{ $s->origin }} → {{ $s->destination }}</td>
                        <td>{{ $s->departure }}</td>
                        <td>Rp {{ number_format($s->price) }}</td>
                        <td>{{ $s->stock }}</td>

                        <td>
                            <a href="/admin/schedules/edit/{{ $s->id }}">Edit</a> |
                            <a href="/admin/schedules/delete/{{ $s->id }}"
                                onclick="return confirm('Hapus jadwal ini?')">Hapus</a>
                        </td>
                    </tr>
                @endforeach

            </table>
        </div>

        <!-- ================= TRANSAKSI ================= -->
        <div class="card">
            <h3>2. Riwayat Transaksi</h3>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Pesawat</th>
                    <th>Kursi</th>
                    <th>Total</th>
                    <th>Bukti</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>

                @foreach ($bookings as $b)
                    <tr>
                        <td>{{ $b->id }}</td>
                        <td>{{ $b->user->name }}</td>
                        <td>{{ $b->schedule->plane_name }}</td>
                        <td>{{ $b->total_seats }}</td>
                        <td>Rp {{ number_format($b->total_price) }}</td>

                        <td>
                            @if ($b->payment_proof)
                                <a href="{{ asset('uploads/' . $b->payment_proof) }}" target="_blank">👁 Lihat</a>
                            @else
                                <span class="badge pending">Belum Upload</span>
                            @endif
                        </td>

                        <td>
                            @if ($b->payment_status == 'pending')
                                <span class="badge pending">Pending</span>
                            @elseif($b->payment_status == 'approved')
                                <span class="badge approved">Approved</span>
                            @else
                                <span class="badge rejected">Rejected</span>
                            @endif
                        </td>

                        <td>
                            @if ($b->payment_proof)
                                @if ($b->payment_status == 'pending')
                                    <a href="/admin/bookings/approve/{{ $b->id }}">Approve</a> |
                                    <a href="/admin/bookings/reject/{{ $b->id }}">Reject</a>
                                @else
                                    <span>Selesai</span>
                                @endif
                            @else
                                <span style="color:#64748b;">Menunggu</span>
                            @endif
                        </td>
                    </tr>
                @endforeach

            </table>
        </div>

    </div>

</body>

</html>
