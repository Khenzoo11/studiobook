<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jadwal {{ $studio->name }} - StudioBook</title>
</head>
<body>
    <a href="{{ route('studios.index') }}">&laquo; Kembali ke Katalog</a>

    <h1>{{ $studio->name }}</h1>
    <p>Tipe: {{ $studio->studioType->name ?? '-' }}</p>
    <p>Harga / Jam: Rp {{ number_format($studio->price_per_hour ?? 0, 0, ',', '.') }}</p>
    <p>{{ $studio->description ?? '' }}</p>

    <hr>

    <h2>Jadwal Ketersediaan ({{ $date }})</h2>
    <form method="GET" action="{{ route('studios.show', $studio->id) }}">
        <label for="date">Pilih Tanggal:</label>
        <input type="date" id="date" name="date" value="{{ $date }}">
        <button type="submit">Cek Jadwal</button>
    </form>

    <br>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>Jam</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($slots as $slot)
                <tr>
                    <td>{{ $slot['label'] }}</td>
                    <td>
                        @if ($slot['available'])
                            <strong>Tersedia</strong>
                        @else
                            <span>Sudah Terbooking</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>