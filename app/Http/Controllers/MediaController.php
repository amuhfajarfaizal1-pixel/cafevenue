<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function showPaymentProof(Request $request, BookingPayment $payment)
    {
        $user = $request->user();
        $booking = $payment->booking()->with('area.cafe')->firstOrFail();

        $allowed = $user->isAdmin()
            || $booking->organizer_id === $user->id
            || $booking->area->cafe->owner_id === $user->id;

        abort_unless($allowed, 403);
        abort_unless(Storage::disk('local')->exists($payment->proof_path), 404);

        return response()->file(Storage::disk('local')->path($payment->proof_path));
    }

    public function showRefundProof(Request $request, Booking $booking)
    {
        $user = $request->user();
        $booking->load('area.cafe');

        $allowed = $user->isAdmin()
            || $booking->organizer_id === $user->id
            || $booking->area->cafe->owner_id === $user->id;

        abort_unless($allowed && $booking->refund_proof_path, 403);
        abort_unless(Storage::disk('local')->exists($booking->refund_proof_path), 404);

        return response()->file(Storage::disk('local')->path($booking->refund_proof_path));
    }

    public function showCafePhoto(string $filename)
    {
        $path = 'cafe-photos/' . basename($filename);
        abort_unless(Storage::disk('local')->exists($path), 404);
        return response()->file(Storage::disk('local')->path($path));
    }
}
