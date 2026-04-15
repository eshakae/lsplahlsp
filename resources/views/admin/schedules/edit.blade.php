<!DOCTYPE html>
<html>

<head>
    <title>Edit Jadwal</title>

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
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        .subtitle {
            text-align: center;
            color: var(--muted);
            margin-bottom: 20px;
        }

        a {
            display: inline-block;
            margin-bottom: 15px;
            color: var(--primary);
            text-decoration: none;
        }

        .card {
            background: var(--card);
            border-radius: 16px;
            padding: 25px;
            box-shadow: var(--shadow);
        }

        form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        label {
            font-size: 13px;
            font-weight: 600;
            color: var(--muted);
            margin-bottom: 6px;
        }

        input,
        select {
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 10px;
            outline: none;
        }

        input:focus,
        select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }

        .full {
            grid-column: span 2;
        }

        button {
            grid-column: span 2;
            padding: 12px;
            border: none;
            border-radius: 10px;
            background: var(--primary);
            color: white;
            font-weight: 600;
            cursor: pointer;
        }

        /* LOGO PREVIEW */
        .airline-preview {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            border: 1px dashed var(--border);
            border-radius: 12px;
            background: #f8fafc;
            margin-bottom: 15px;
        }

        .airline-preview img {
            width: 50px;
            height: 50px;
            object-fit: contain;
        }

        @media (max-width: 768px) {
            form {
                grid-template-columns: 1fr;
            }

            .full,
            button {
                grid-column: span 1;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <h2>Edit Jadwal Penerbangan ✈️</h2>
        <div class="subtitle">Update data jadwal pesawat</div>

        <a href="/dashboard">← Kembali ke Dashboard</a>

        <div class="card">

            <!-- LOGO PREVIEW -->
            <div class="airline-preview">
                <img id="airlineLogo" src="/image/GarudaIndonesia.png">
                <div>
                    <strong id="airlineName">{{ $schedule->plane_name }}</strong>
                    <div style="font-size:12px;color:#64748b;">Logo maskapai</div>
                </div>
            </div>

            <form action="/admin/schedules/update/{{ $schedule->id }}" method="POST">
                @csrf

                <!-- MASKAPAI -->
                <div class="form-group full">
                    <label>Maskapai</label>
                    <select name="plane_name" id="airlineSelect" onchange="changeAirline()" required>
                        <option value="Garuda Indonesia"
                            {{ $schedule->plane_name == 'Garuda Indonesia' ? 'selected' : '' }}>Garuda Indonesia
                        </option>
                        <option value="Lion Air" {{ $schedule->plane_name == 'Lion Air' ? 'selected' : '' }}>Lion Air
                        </option>
                        <option value="Citilink" {{ $schedule->plane_name == 'Citilink' ? 'selected' : '' }}>Citilink
                        </option>
                        <option value="AirAsia" {{ $schedule->plane_name == 'AirAsia' ? 'selected' : '' }}>AirAsia
                        </option>
                        <option value="Batik Air" {{ $schedule->plane_name == 'Batik Air' ? 'selected' : '' }}>Batik Air
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Asal</label>
                    <input type="text" name="origin" value="{{ $schedule->origin }}" required>
                </div>

                <div class="form-group">
                    <label>Tujuan</label>
                    <input type="text" name="destination" value="{{ $schedule->destination }}" required>
                </div>

                <div class="form-group">
                    <label>Waktu Keberangkatan</label>
                    <input type="datetime-local" name="departure"
                        value="{{ date('Y-m-d\TH:i', strtotime($schedule->departure)) }}" required>
                </div>

                <div class="form-group">
                    <label>Harga</label>
                    <input type="number" name="price" value="{{ $schedule->price }}" required>
                </div>

                <div class="form-group full">
                    <label>Stok Kursi</label>
                    <input type="number" name="stock" value="{{ $schedule->stock }}" required>
                </div>

                <button type="submit">Update Jadwal</button>

            </form>

        </div>

    </div>

    <script>
        function changeAirline() {
            const select = document.getElementById("airlineSelect");
            const logo = document.getElementById("airlineLogo");
            const name = document.getElementById("airlineName");

            const value = select.value.toLowerCase();

            name.innerText = select.value || "Pilih Maskapai";

            const logos = {
                "garuda indonesia": "/image/GarudaIndonesia.png",
                "lion air": "/image/LionAir.png",
                "citilink": "/image/Citilink.png",
                "airasia": "/image/AirAsia.png",
                "batik air": "/image/BatikAir.png"
            };

            if (logos[value]) {
                logo.src = logos[value];
            } else {
                logo.src = "/images/default.png";
            }
        }
    </script>

</body>

</html>
