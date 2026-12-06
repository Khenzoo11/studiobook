@extends('layouts.bootstrap')
@section('title', 'Detail Booking #'.$booking->id)

@section('content')
<a href="{{ route('admin.bookings.index') }}" class="btn btn-link px-0">&larr; Kembali</a>
<h3 class="mb-3">Booking #{{ $booking->id }}</h3>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card"><div class="card-body">
            <h5 class="card-title">Data Booking</h5>
            <table class="table table-sm mb-0">
                <tr><th>User</th><td>{{ $booking->user->name ?? '-' }}</td></tr>
                <tr><th>Studio</th><td>{{ $booking->studio->name ?? '-' }}</td></tr>
                <tr><th>Tanggal</th><td>{{ $booking->booking_date->format('d/m/Y') }}</td></tr>
                <tr><th>Jam</th><td>{{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }} ({{ $booking->duration_hours }} jam)</td></tr>
                <tr><th>Total</th><td>Rp {{ number_format($booking->total_cost, 0, ',', '.') }}</td></tr>
                <tr><th>Catatan</th><td>{{ $booking->notes ?: '-' }}</td></tr>
                <tr><th>Status</th><td>{{ $booking->status }}</td></tr>
                <tr><th>Pembayaran</th><td>{{ str_replace('_', ' ', $booking->payment_status) }}</td></tr>
                @if($booking->rejection_reason)
                    <tr><th>Alasan penolakan</th><td>{{ $booking->rejection_reason }}</td></tr>
                @endif
            </table>
        </div></div>
    </div>

    <div class="col-md-6">
        <div class="card"><div class="card-body">
            <h5 class="card-title">Bukti DP</h5>
            @if($booking->dp_proof)
                <img src="{{ asset('storage/'.$booking->dp_proof) }}" class="img-fluid rounded border mb-3" alt="Bukti DP">
            @else
                <p class="text-muted">Belum ada bukti DP.</p>
            @endif

            @if($booking->payment_status === 'menunggu_verifikasi')
                <form method="POST" action="{{ route('admin.bookings.verify-payment', $booking) }}" class="mb-2"
                      onsubmit="return confirm('Verifikasi bukti DP ini?')">
                    @csrf @method('PATCH')
                    <button class="btn btn-success btn-sm">Verifikasi DP</button>
                </form>
                <form method="POST" action="{{ route('admin.bookings.reject-payment', $booking) }}"
                      onsubmit="return confirm('Tolak bukti DP ini?')">
                    @csrf @method('PATCH')
                    <input type="text" name="rejection_reason" class="form-control form-control-sm mb-2"
                           placeholder="Alasan bukti DP ditolak" required>
                    <button class="btn btn-outline-danger btn-sm">Tolak DP</button>
                </form>
            @endif
        </div></div>
    </div>
</div>

<div class="card mt-3"><div class="card-body">
    <h5 class="card-title">Tindakan Booking</h5>

    @if($booking->status === 'pending')
        <div class="d-flex flex-wrap gap-3">
            <form method="POST" action="{{ route('admin.bookings.approve', $booking) }}"
                  onsubmit="return confirm('Setujui booking ini?')">
                @csrf @method('PATCH')
                <button class="btn btn-success" @disabled($booking->payment_status !== 'terverifikasi')>Setujui</button>
                @if($booking->payment_status !== 'terverifikasi')
                    <div class="form-text">Verifikasi DP dulu sebelum menyetujui.</div>
                @endif
            </form>

            <form method="POST" action="{{ route('admin.bookings.reject', $booking) }}" class="d-flex gap-2"
                  onsubmit="return confirm('Tolak booking ini?')">
                @csrf @method('PATCH')
                <input type="text" name="rejection_reason" class="form-control" placeholder="Alasan penolakan" required>
                <button class="btn btn-danger">Tolak</button>
            </form>
        </div>
    @elseif($booking->status === 'approved')
        <form method="POST" action="{{ route('admin.bookings.complete', $booking) }}"
              onsubmit="return confirm('Tandai booking ini selesai?')">
            @csrf @method('PATCH')
            <button class="btn btn-primary">Selesaikan</button>
        </form>
    @else
        <p class="text-muted mb-0">Tidak ada tindakan untuk status <strong>{{ $booking->status }}</strong>.</p>
    @endif
</div></div>
@endsection