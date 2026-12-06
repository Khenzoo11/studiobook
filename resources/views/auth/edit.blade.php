<!DOCTYPE html>
<html>
<head>
    <title>Edit Booking</title>
</head>
<body>

    <h1>Edit Booking Studio</h1>

    @if ($errors->any())
    <div style="color: red;">
        <strong>Terjadi kesalahan:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if (session('booking_error'))
    <p style="color: red;">
        {{ session('booking_error') }}
    </p>
@endif

    <form action="{{ route('booking.update', $booking->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama:</label><br>
        <input type="text" name="name" value="{{ old('name', $booking->name) }}" required>
        <br><br>

        <label>Email:</label><br>
        <input type="email" name="email" value="{{ old('email', $booking->email) }}" required>
        <br><br>

        <label>Nomor Telepon:</label><br>
        <input type="text" name="phone" value="{{ old('phone', $booking->phone) }}" required>
        <br><br>

        <label>Tanggal Booking:</label><br>
        <input type="date" name="booking_date" value="{{ old('booking_date', $booking->booking_date) }}" required>
        <br><br>

        <label>Jam Mulai:</label><br>
        <input type="time" name="booking_time" value="{{ old('booking_time', $booking->booking_time) }}" required>
        <br><br>

        <label>Jam Selesai:</label><br>
        <input type="time" name="booking_end_time" value="{{ old('booking_end_time', $booking->booking_end_time) }}" required>
        <br><br>

        <label>Jenis Studio:</label><br>
        <select name="studio_type" required>
            <option value="musik" {{ $booking->studio_type == 'musik' ? 'selected' : '' }}>Musik</option>
            <option value="foto" {{ $booking->studio_type == 'foto' ? 'selected' : '' }}>Foto</option>
        </select>
        <br><br>

        <label>Durasi:</label><br>
        <input type="number" name="duration" value="{{ old('duration', $booking->duration) }}" min="1" required>
        <br><br>

        <label>Jumlah Tamu:</label><br>
        <input type="number" name="guests" value="{{ old('guests', $booking->guests) }}" min="1" required>
        <br><br>

        <label>Catatan:</label><br>
        <textarea name="notes">{{ old('notes', $booking->notes) }}</textarea>
        <br><br>

        <button type="submit">Simpan Perubahan</button>
        <a href="/dashboard">Kembali</a>
    </form>

</body>
</html>