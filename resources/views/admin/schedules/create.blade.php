<!DOCTYPE html>
<html>

<head>
    <title>Tambah Jadwal Baru</title>

    <style>
        :root {
            --bg: #f6f8fc;
            --card: #ffffff;
            --text: #0f172a;
            --muted: #64748b;
            --primary: #2563eb;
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
            text-decoration: none;
            color: var(--primary);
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

        /* PREVIEW */
        .airline-preview {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            border: 1px dashed var(--border);
            border-radius: 12px;
            background: #f8fafc;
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

        <h2>Tambah Jadwal Penerbangan ✈️</h2>
        <div class="subtitle">Masukkan data jadwal baru untuk sistem tiket</div>

        <a href="/dashboard">← Kembali ke Dashboard</a>

        <div class="card">

            <!-- PREVIEW LOGO -->
            <div class="airline-preview">
                <img id="airlineLogo" src="/image/GarudaIndonesia.png">
                <div>
                    <strong id="airlineName">Pilih Maskapai</strong>
                    <div style="font-size:12px;color:#64748b;">Logo akan berubah otomatis</div>
                </div>
            </div>

            <br>

            <form action="/admin/schedules/store" method="POST">
                @csrf

                <!-- MASKAPAI -->
                <div class="form-group full">
                    <label>Maskapai</label>
                    <select name="plane_name" id="airlineSelect" onchange="changeAirline()" required>
                        <option value="">-- Pilih Maskapai --</option>
                        <option value="Garuda Indonesia">Garuda Indonesia</option>
                        <option value="Lion Air">Lion Air</option>
                        <option value="Citilink">Citilink</option>
                        <option value="AirAsia">AirAsia</option>
                        <option value="Batik Air">Batik Air</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Asal</label>
                    <input type="text" name="origin" required>
                </div>

                <div class="form-group">
                    <label>Tujuan</label>
                    <input type="text" name="destination" required>
                </div>

                <div class="form-group">
                    <label>Waktu</label>
                    <input type="datetime-local" name="departure" required>
                </div>

                <div class="form-group">
                    <label>Harga</label>
                    <input type="number" name="price" required>
                </div>

                <div class="form-group full">
                    <label>Stok Kursi</label>
                    <input type="number" name="stock" required>
                </div>

                <button type="submit">Simpan Jadwal</button>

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
