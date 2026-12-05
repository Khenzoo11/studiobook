<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingManagementController extends Controller
{
    public function index(Request $request)
    {
        $bookings = Booking::with(['user', 'studio'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'studio']);

        return view('admin.bookings.show', compact('booking'));
    }

    // Admin menyatakan bukti DP valid
    public function verifyPayment(Booking $booking)
    {
        $ok = DB::transaction(function () use ($booking) {
            $b = Booking::lockForUpdate()->findOrFail($booking->id);

            if ($b->payment_status !== 'menunggu_verifikasi') {
                return false;
            }

            $b->update(['payment_status' => 'terverifikasi', 'rejection_reason' => null]);
            return true;
        });

        return back()->with($ok ? 'success' : 'error',
            $ok ? 'Bukti DP diverifikasi.' : 'Bukti DP tidak dalam status menunggu verifikasi.');
    }

    // Admin menolak bukti DP (user bisa upload ulang)
    public function rejectPayment(Request $request, Booking $booking)
    {
        $data = $request->validate(['rejection_reason' => 'required|string|max:255']);

        $ok = DB::transaction(function () use ($booking, $data) {
            $b = Booking::lockForUpdate()->findOrFail($booking->id);

            if ($b->payment_status !== 'menunggu_verifikasi') {
                return false;
            }

            $b->update([
                'payment_status' => 'ditolak',
                'rejection_reason' => $data['rejection_reason'],
            ]);
            return true;
        });

        return back()->with($ok ? 'success' : 'error',
            $ok ? 'Bukti DP ditolak.' : 'Bukti DP tidak dalam status menunggu verifikasi.');
    }

    // Setujui booking: hanya jika masih pending dan DP sudah terverifikasi
    public function approve(Booking $booking)
    {
        $ok = DB::transaction(function () use ($booking) {
            $b = Booking::lockForUpdate()->findOrFail($booking->id);

            if ($b->status !== 'pending' || $b->payment_status !== 'terverifikasi') {
                return false;
            }

            $b->update(['status' => 'approved', 'rejection_reason' => null]);
            return true;
        });

        return back()->with($ok ? 'success' : 'error',
            $ok ? 'Booking disetujui.' : 'Booking hanya bisa disetujui jika Pending dan DP sudah terverifikasi.');
    }

    // Tolak booking
    public function reject(Request $request, Booking $booking)
    {
        $data = $request->validate(['rejection_reason' => 'required|string|max:255']);

        $ok = DB::transaction(function () use ($booking, $data) {
            $b = Booking::lockForUpdate()->findOrFail($booking->id);

            if ($b->status !== 'pending') {
                return false;
            }

            $b->update(['status' => 'rejected', 'rejection_reason' => $data['rejection_reason']]);
            return true;
        });

        return back()->with($ok ? 'success' : 'error',
            $ok ? 'Booking ditolak.' : 'Hanya booking Pending yang bisa ditolak.');
    }

    // Selesaikan booking yang sudah disetujui
    public function complete(Booking $booking)
    {
        $ok = DB::transaction(function () use ($booking) {
            $b = Booking::lockForUpdate()->findOrFail($booking->id);

            if ($b->status !== 'approved') {
                return false;
            }

            $b->update(['status' => 'completed']);
            return true;
        });

        return back()->with($ok ? 'success' : 'error',
            $ok ? 'Booking diselesaikan.' : 'Hanya booking Approved yang bisa diselesaikan.');
    }
}