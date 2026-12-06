
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Booking</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            margin: 0;
            padding: 40px 15px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px #0001;
        }

        h1 {
            text-align: center;
            color: #222;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .hasil {
            background: #fce8e9;
            color: #c1121f;
            font-weight: bold;
        }

        .total {
            background: #e8f5e9;
            color: #187a32;
            font-size: 20px;
            font-weight: bold;
        }

        .pesan {
            color: red;
            margin-top: 10px;
        }

        button {
            width: 100%;
            margin-top: 25px;
            padding: 13px;
            background: #e63946;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #c1121f;
        }
    </style>
</head>




<body>

<div class="container">

    <h1>Form Booking</h1>

    <form action="{{ url('/booking') }}" method="POST">
        @csrf

        <label>Nama Lengkap</label>
        <input type="text" name="name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Nomor Telepon</label>
        <input type="text" name="phone" required>

       <label>Pilih Studio</label>
<select id="pilihStudio" name="studio_type" required>
    <option value="">-- Pilih Studio --</option>
    <option value="musik">Studio Musik - Rp100.000/jam</option>
    <option value="foto">Studio Foto - Rp150.000/jam</option>
</select>

        <label>Tanggal Booking</label>
<input
    type="date"
    name="booking_date"
    id="tanggalBooking"
    required
>

<p id="pesanTanggal" style="color:red;"></p>
        <label>Jam Mulai</label>
        <input type="time" name="booking_time" id="jamMulai" required>

       <label>Jam Selesai</label>
<input
    type="time"
    id="jamSelesai"
    name="booking_end_time"
    required
>

        <label>Durasi Booking (Jam)</label>
<input
    type="number"
    name="duration"
    id="durasi"
    readonly
    required
>

        <p id="pesan" class="pesan"></p>

        <label>Total Biaya Booking</label>
        <input
            type="text"
            id="totalBiaya"
            class="total"
            value="Rp0"
            readonly
        >

        <label>Jumlah Tamu</label>
        <input type="number" name="guests" min="1" required>

        <label>Catatan</label>
        <textarea name="notes" rows="4"></textarea>

        <button type="submit">Kirim Booking</button>

    </form>

</div>

<script>
    const pilihStudio = document.getElementById("pilihStudio");
    const jamMulai = document.getElementById("jamMulai");
    const jamSelesai = document.getElementById("jamSelesai");
    const durasi = document.getElementById("durasi");
    const totalBiaya = document.getElementById("totalBiaya");
    const pesan = document.getElementById("pesan");

    function hitungBiaya() {

        const harga = pilihStudio.value === "musik" ? 100000 :
              pilihStudio.value === "foto" ? 150000 : 0;

        if (!jamMulai.value || !jamSelesai.value) {
            durasi.value = "";
            totalBiaya.value = "Rp0";
            pesan.innerText = "";
            return;
        }

        const mulai = jamMulai.value.split(":");
        const selesai = jamSelesai.value.split(":");

        const menitMulai =
            Number(mulai[0]) * 60 + Number(mulai[1]);

        const menitSelesai =
            Number(selesai[0]) * 60 + Number(selesai[1]);

        const selisih = menitSelesai - menitMulai;

        if (selisih <= 0) {
            durasi.value = "";
            totalBiaya.value = "Rp0";
            pesan.innerText =
                "Jam selesai harus setelah jam mulai.";
            return;
        }

        if (selisih % 60 !== 0) {
            durasi.value = "";
            totalBiaya.value = "Rp0";
            pesan.innerText =
                "Durasi harus dalam kelipatan 1 jam.";
            return;
        }

        pesan.innerText = "";

        const jumlahJam = selisih / 60;

        durasi.value = jumlahJam;

        if (harga > 0) {
            const total = harga * jumlahJam;

            totalBiaya.value = "Rp" +
                total.toLocaleString("id-ID");
        } else {
            totalBiaya.value = "Pilih studio terlebih dahulu";
        }
    }

    pilihStudio.addEventListener("change", hitungBiaya);
    jamMulai.addEventListener("change", hitungBiaya);
    jamSelesai.addEventListener("change", hitungBiaya);

const tanggalBooking = document.getElementById("tanggalBooking");
const pesanTanggal = document.getElementById("pesanTanggal");

tanggalBooking.addEventListener("change", function () {
    const hariIni = new Date();
    const tahun = hariIni.getFullYear();
    const bulan = String(hariIni.getMonth() + 1).padStart(2, "0");
    const tanggal = String(hariIni.getDate()).padStart(2, "0");

    const tanggalSekarang = `${tahun}-${bulan}-${tanggal}`;

    if (tanggalBooking.value < tanggalSekarang) {
        pesanTanggal.innerText = "Tanggal booking sudah lewat! Silakan pilih tanggal hari ini atau setelahnya.";
    } else {
        pesanTanggal.innerText = "";
    }
});

</script>

@if (session()->has('booking_error'))
    <script>
        alert("Jadwal studio sudah dibooking. Silakan pilih jam lain!");
    </script>
@endif
</body>
</html>


