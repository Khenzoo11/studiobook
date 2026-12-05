
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Studio</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 700px;
            margin: 30px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        h1 {
            color: #e63946;
            text-align: center;
        }

        h2 {
            color: #333;
        }

        .harga {
            color: #e63946;
            font-size: 22px;
            font-weight: bold;
        }

        .informasi {
            line-height: 1.8;
        }

        .tombol {
            display: inline-block;
            background: #e63946;
            color: white;
            padding: 12px 25px;
            border-radius: 6px;
            text-decoration: none;
            margin-top: 15px;
        }

        .tombol:hover {
            background: #c1121f;
        }

        .kembali {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #e63946;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>Detail Studio</h1>

        <h2 id="namaStudio">Studio Musik</h2>

        <div class="informasi">
            <p><strong>Kategori:</strong> <span id="kategori">Studio Musik</span></p>

            <p>
                <strong>Deskripsi:</strong>
                <span id="deskripsi">
                    Studio untuk latihan musik, bermain band,
                    dan melakukan rekaman musik.
                </span>
            </p>

            <p>
                <strong>Fasilitas:</strong>
                <span id="fasilitas">
                    Sound system, mikrofon, speaker, dan alat musik.
                </span>
            </p>

            <p><strong>Harga Sewa:</strong></p>
            <p class="harga" id="harga">Rp100.000 / jam</p>
        </div>

        <a href="/booking" class="tombol">
            Booking Sekarang
        </a>

        <a href="/studios" class="kembali">
            Kembali ke Katalog Studio
        </a>

    </div>

    <script>
        const parameter = new URLSearchParams(window.location.search);
        const studio = parameter.get("studio");

        if (studio === "foto") {
            document.getElementById("namaStudio").innerText = "Studio Foto";

            document.getElementById("kategori").innerText = "Studio Foto";

            document.getElementById("deskripsi").innerText =
                "Studio untuk pemotretan produk, foto keluarga, foto pribadi, dan kebutuhan fotografi lainnya.";

            document.getElementById("fasilitas").innerText =
                "Kamera, lighting, backdrop, tripod, dan perlengkapan fotografi.";

            document.getElementById("harga").innerText = "Rp150.000 / jam";
        }
    </script>

</body>
</html>
