
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Studio</title>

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

        h1 {
            text-align: center;
            color: #e63946;
        }

        .deskripsi {
            text-align: center;
            color: #555;
        }

        .filter {
            text-align: center;
            margin: 25px 0;
        }

        input, select {
            padding: 12px;
            margin: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            display: flex;
            gap: 25px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .studio {
            background: white;
            width: 350px;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        .studio h2 {
            color: #333;
        }

        .harga {
            color: #e63946;
            font-weight: bold;
            font-size: 20px;
        }

        button {
            background: #e63946;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #c1121f;
        }

        .kembali {
            display: block;
            text-align: center;
            margin-top: 30px;
            color: #e63946;
        }

        #tidakDitemukan {
            text-align: center;
            color: #777;
            display: none;
        }
        .tombol {
    display: inline-block;
    background: #e63946;
    color: white;
    padding: 12px 25px;
    border-radius: 6px;
    text-decoration: none;
    cursor: pointer;
}

.tombol:hover {
    background: #c1121f;
}
    </style>
</head>

<body>

    <h1>Katalog Studio</h1>

    <p class="deskripsi">
        Silakan pilih studio yang ingin Anda booking.
    </p>

    <div class="filter">

        <input
            type="text"
            id="searchStudio"
            placeholder="Cari nama studio..."
            onkeyup="filterStudio()"
        >

        <select id="filterKategori" onchange="filterStudio()">
            <option value="semua">Semua Kategori</option>
            <option value="musik">Studio Musik</option>
            <option value="foto">Studio Foto</option>
        </select>

    </div>

    <div class="container">

        <div class="studio" data-kategori="musik">
            <h2>Studio Musik</h2>
            <p>Studio untuk latihan dan rekaman musik.</p>
            <p class="harga">Rp100.000 / jam</p>
            <a href="/studio-detail" class="tombol">Lihat Detail</a>
        </div>

        <div class="studio" data-kategori="foto">
            <h2>Studio Foto</h2>
            <p>Studio untuk kebutuhan fotografi.</p>
            <p class="harga">Rp150.000 / jam</p>
           <a href="/studio-detail?studio=foto" class="tombol">Lihat Detail</a>
        </div>

    </div>

    <p id="tidakDitemukan">Studio tidak ditemukan.</p>

    <a href="/dashboard" class="kembali">
        Kembali ke Dashboard
    </a>

    <script>
        function filterStudio() {

            let search = document
                .getElementById("searchStudio")
                .value.toLowerCase();

            let kategori = document
                .getElementById("filterKategori")
                .value;

            let studios = document.querySelectorAll(".studio");
            let jumlahTampil = 0;

            studios.forEach(function(studio) {

                let nama = studio
                    .querySelector("h2")
                    .innerText.toLowerCase();

                let jenis = studio.getAttribute("data-kategori");

                if (
                    nama.includes(search) &&
                    (kategori === "semua" || kategori === jenis)
                ) {
                    studio.style.display = "block";
                    jumlahTampil++;
                } else {
                    studio.style.display = "none";
                }

            });

            document.getElementById("tidakDitemukan").style.display =
                jumlahTampil === 0 ? "block" : "none";
        }
    </script>

</body>
</html>
