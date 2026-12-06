<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    // Form upload bukti DP
    public function create(Booking $booking)
    {
        $this->authorizeOwner($booking);

        return view('user.payments.create', compact('booking'));
    }

    // Simpan bukti DP
    public function store(Request $request, Booking $booking)
    {
        $this->authorizeOwner($booking);

        $request->validate([
            'dp_proof' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $result = DB::transaction(function () use ($request, $booking) {
            $b = Booking::lockForUpdate()->findOrFail($booking->id);

            // Hanya booking pending, dan pembayaran belum diverifikasi
            if ($b->status !== 'pending' || $b->payment_status === 'terverifikasi') {
                return false;
            }

            $oldProof = $b->dp_proof;
            $path = $request->file('dp_proof')->store('dp_proofs', 'public');

            $b->update([
                'dp_proof' => $path,
                'payment_status' => 'menunggu_verifikasi',
                'rejection_reason' => null,
            ]);

            // Hapus file lama kalau upload ulang
            if ($oldProof) {
                Storage::disk('public')->delete($oldProof);
            }

            return true;
        });

        if (! $result) {
            return back()->with('error', 'Bukti DP tidak bisa diupload untuk booking ini.');
        }

        return back()->with('success', 'Bukti DP berhasil diupload. Menunggu verifikasi admin.');
    }

    // Ownership check: user hanya boleh akses booking miliknya
    private function authorizeOwner(Booking $booking): void
    {
        abort_unless($booking->user_id === auth()->id(), 403);
    }
}