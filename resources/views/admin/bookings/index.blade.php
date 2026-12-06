@extends('layouts.bootstrap')
@section('title', 'Daftar Booking')

@section('content')
<h3 class="mb-3">Daftar Booking</h3>

<form method="GET" class="row g-2 mb-3">
    <div class="col-auto">
        <select name="status" class="form-select" onchange="this.form.submit()">
            <option value="">Semua status</option>
            @foreach(['pending','approved','rejected','completed','cancelled'] as $s)
                <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th><th>User</th><th>Studio</th><th>Tanggal</th>
                    <th>Jam</th><th>Total</th><th>Pembayaran</th><th>Status</th><th></th>
                </tr>
            </thead>
            <tbody>
            @forelse($bookings as $b)
                <tr>
                    <td>{{ $b->id }}</td>
                    <td>{{ $b->user->name ?? '-' }}</td>
                    <td>{{ $b->studio->name ?? '-' }}</td>
                    <td>{{ $b->booking_date->format('d/m/Y') }}</td>
                    <td>{{ substr($b->start_time, 0, 5) }} - {{ substr($b->end_time, 0, 5) }}</td>
                    <td>Rp {{ number_format($b->total_cost, 0, ',', '.') }}</td>
                    <td><span class="badge text-bg-secondary">{{ str_replace('_', ' ', $b->payment_status) }}</span></td>
                    <td>
                        @php
                            $color = match($b->status) {
                                'approved' => 'success', 'rejected' => 'danger',
                                'completed' => 'primary', 'cancelled' => 'dark', default => 'warning',
                            };
                        @endphp
                        <span class="badge text-bg-{{ $color }}">{{ $b->status }}</span>
                    </td>
                    <td><a href="{{ route('admin.bookings.show', $b) }}" class="btn btn-sm btn-outline-dark">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="9" class="text-center text-muted py-4">Belum ada booking.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $bookings->links('pagination::bootstrap-5') }}</div>
@endsection