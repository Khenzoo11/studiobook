<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index()
    {
        return view('bookings.index');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string',
            'booking_date' => 'required|date|after_or_equal:today',
            'booking_time' => 'required|date_format:H:i',
            'booking_end_time' => 'required|date_format:H:i|after:booking_time',
            'studio_type' => 'required|in:musik,foto',
            'duration' => 'required|integer|min:1',
            'guests' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $bentrok = Booking::where('booking_date', $data['booking_date'])
            ->where('studio_type', $data['studio_type'])
            ->where('status', '!=', 'cancelled')
            ->where('booking_time', '<', $data['booking_end_time'])
            ->where('booking_end_time', '>', $data['booking_time'])
            ->exists();

        if ($bentrok) {
            return back()
                ->withInput()
                ->with('booking_error', 'Jadwal studio sudah dibooking. Silakan pilih jam lain!');
        }

        $data['user_id'] = Auth::id();

        Booking::create($data);

        return redirect('/booking')
            ->with('success', 'Booking berhasil dikirim!');
    }

    // Menampilkan halaman edit booking
    public function edit(Booking $booking)
    {
        abort_unless($booking->user_id == Auth::id(), 403);
        abort_unless($booking->status == 'pending', 403);

        return view('bookings.edit', compact('booking'));
    }

    // Memperbarui booking
    public function update(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id == Auth::id(), 403);
        abort_unless($booking->status == 'pending', 403);

        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string',
            'booking_date' => 'required|date|after_or_equal:today',
            'booking_time' => 'required|date_format:H:i:s',
            'booking_end_time' => 'required|date_format:H:i:s|after:booking_time',
            'studio_type' => 'required|in:musik,foto',
            'duration' => 'required|integer|min:1',
            'guests' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $bentrok = Booking::where('booking_date', $data['booking_date'])
            ->where('studio_type', $data['studio_type'])
            ->where('status', '!=', 'cancelled')
            ->where('booking_time', '<', $data['booking_end_time'])
            ->where('booking_end_time', '>', $data['booking_time'])
            ->where('id', '!=', $booking->id)
            ->exists();

        if ($bentrok) {
            return back()
                ->withInput()
                ->with('booking_error', 'Jadwal studio sudah dibooking!');
        }

        $booking->update($data);

        return redirect('/dashboard')
            ->with('success', 'Booking berhasil diperbarui!');
    }

    public function cancel($id)
{
    $booking = Booking::findOrFail($id);

    if ($booking->user_id != Auth::id()) {
        abort(403);
    }

    if ($booking->status != 'pending') {
        return back()->with('booking_error', 'Booking tidak bisa dibatalkan!');
    }

    $booking->status = 'cancelled';
    $booking->save();

    return redirect('/dashboard')
        ->with('success', 'Booking berhasil dibatalkan!');
}
}