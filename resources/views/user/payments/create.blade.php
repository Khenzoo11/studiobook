@extends('layouts.bootstrap')
@section('title', 'Upload Bukti DP')

@section('content')
<h3 class="mb-3">Upload Bukti DP</h3>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card"><div class="card-body">
            <h5 class="card-title">Booking #{{ $booking->id }}</h5>
            <table class="table table-sm mb-0">
                <tr><th>Studio</th><td>{{ $booking->studio->name ?? '-' }}</td></tr>
                <tr><th>Tanggal</th><td>{{ $booking->booking_date->format('d/m/Y') }}</td></tr>
                <tr><th>Jam</th><td>{{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }}</td></tr>
                <tr><th>Total</th><td>Rp {{ number_format($booking->total_cost, 0, ',', '.') }}</td></tr>
                <tr><th>Status</th><td>{{ $booking->status }}</td></tr>
                <tr><th>Pembayaran</th><td>{{ str_replace('_', ' ', $booking->payment_status) }}</td></tr>
                @if($booking->payment_status === 'ditolak' && $booking->rejection_reason)
                    <tr><th>Alasan ditolak</th><td class="text-danger">{{ $booking->rejection_reason }}</td></tr>
                @endif
            </table>
        </div></div>
    </div>

    <div class="col-md-6">
        <div class="card"><div class="card-body">
            <h5 class="card-title">Bukti Transfer DP</h5>

            @if($booking->dp_proof)
                <p class="mb-1 text-muted">Bukti saat ini:</p>
                <img src="{{ asset('storage/'.$booking->dp_proof) }}" class="img-fluid rounded border mb-3" alt="Bukti DP">
            @endif

            @if($booking->status === 'pending' && $booking->payment_status !== 'terverifikasi')
                <form method="POST" action="{{ route('user.payments.store', $booking) }}" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="dp_proof" class="form-control mb-2" accept=".jpg,.jpeg,.png" required>
                    <div class="form-text mb-3">Format JPG atau PNG, maksimal 2 MB.</div>
                    <button class="btn btn-primary">Upload</button>
                </form>
            @else
                <p class="text-muted mb-0">Bukti DP tidak bisa diubah untuk booking ini.</p>
            @endif
        </div></div>
    </div>
</div>
@endsection