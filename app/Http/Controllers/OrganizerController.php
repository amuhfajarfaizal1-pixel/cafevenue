<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingPayment;
use App\Models\MasterAreaType;
use App\Models\MasterFacility;
use App\Models\PlatformReport;
use App\Models\ProposalTemplate;
use App\Models\Review;
use App\Models\User;
use App\Models\VenueArea;
use App\Models\VenueMessage;
use App\Services\AuditService;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrganizerController extends Controller
{
    public function __construct(private BookingService $bookingService)
    {
    }

    public function dashboard(Request $request)
    {
        $this->bookingService->releaseExpiredHolds();
        $user = $request->user();

        $bookings = Booking::with(['area.cafe', 'latestPayment', 'review'])
            ->where('organizer_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $stats = [
            'total' => Booking::where('organizer_id', $user->id)->count(),
            'waiting' => Booking::where('organizer_id', $user->id)->where('status', Booking::STATUS_MENUNGGU)->count(),
            'need_dp' => Booking::where('organizer_id', $user->id)->where('status', Booking::STATUS_DISETUJUI)->count(),
            'confirmed' => Booking::where('organizer_id', $user->id)->where('status', Booking::STATUS_TERKONFIRMASI)->count(),
        ];

        $messages = VenueMessage::with('area.cafe')
            ->where('sender_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('organizer.dashboard', compact('bookings', 'stats', 'messages'));
    }

    public function venues(Request $request)
    {
        return app(PublicController::class)->catalog($request);
    }

    public function bookings(Request $request)
    {
        $this->bookingService->releaseExpiredHolds();
        $user = $request->user();

        $bookings = Booking::with(['area.cafe', 'payments', 'review'])
            ->where('organizer_id', $user->id)
            ->latest()
            ->get();

        return view('organizer.bookings', compact('bookings'));
    }

    public function storeBooking(Request $request, VenueArea $area)
    {
        $data = $request->validate([
            'event_name' => ['required', 'string', 'max:150'],
            'event_type' => ['required', 'string', 'max:50'],
            'event_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'estimated_participants' => ['required', 'integer', 'min:1'],
            'needed_facilities' => ['nullable', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $booking = $this->bookingService->createBooking($request->user(), $area, $data);

        return redirect()->route('organizer.bookings')
            ->with('toast_success', "Pengajuan booking {$booking->booking_code} terkirim. Status: Menunggu Persetujuan.");
    }

    public function uploadPayment(Request $request, Booking $booking)
    {
        abort_unless($booking->organizer_id === $request->user()->id, 403);

        // Enforce the DP deadline at the point of upload as well as in the scheduler.
        // This closes the gap where a late upload arrives before the next scheduler tick.
        $this->bookingService->releaseExpiredHolds();
        $booking->refresh();

        if ($booking->status !== Booking::STATUS_DISETUJUI) {
            return back()->with('toast_error', 'Bukti DP hanya dapat diunggah jika booking berstatus Disetujui / Menunggu DP.');
        }

        if (! in_array($booking->payment_status, [Booking::PAY_BELUM_BAYAR, Booking::PAY_TIDAK_VALID], true)) {
            return back()->with('toast_error', 'Bukti pembayaran sebelumnya masih dalam proses verifikasi. Tunggu keputusan pengelola sebelum mengunggah ulang.');
        }

        $data = $request->validate([
            'sender_bank' => ['required', 'string', 'max:80'],
            'sender_name' => ['required', 'string', 'max:120'],
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:4096'],
        ]);

        $path = $request->file('proof')->store('payment-proofs', 'local');

        BookingPayment::create([
            'booking_id' => $booking->id,
            'amount' => $booking->dp_amount,
            'sender_bank' => $data['sender_bank'],
            'sender_name' => $data['sender_name'],
            'proof_path' => $path,
            'status' => Booking::PAY_MENUNGGU_VERIFIKASI,
        ]);

        $booking->update([
            'payment_status' => Booking::PAY_MENUNGGU_VERIFIKASI,
        ]);

        $booking->load('area.cafe');
        AuditService::notify(
            $booking->area->cafe->owner_id,
            'Bukti DP Diunggah',
            "Penyelenggara {$booking->organizer_name} mengunggah bukti DP untuk {$booking->event_name} ({$booking->booking_code}).",
            'info',
            route('cafe.bookings')
        );

        AuditService::log($request->user(), 'payment.uploaded', Booking::class, $booking->id, "Bukti DP diunggah untuk {$booking->booking_code}.");

        return back()->with('toast_success', 'Bukti transfer DP berhasil dikirim. Menunggu verifikasi pengelola cafe.');
    }

    public function requestCancel(Request $request, Booking $booking)
    {
        abort_unless($booking->organizer_id === $request->user()->id, 403);

        if (! in_array($booking->status, [Booking::STATUS_MENUNGGU, Booking::STATUS_DISETUJUI, Booking::STATUS_TERKONFIRMASI], true)) {
            return back()->with('toast_error', 'Booking ini tidak dapat dibatalkan lagi.');
        }

        $data = $request->validate([
            'cancellation_reason' => ['required', 'string', 'max:500'],
        ]);

        $needsRefund = $booking->payment_status === Booking::PAY_TERVERIFIKASI;

        $booking->update([
            'status' => Booking::STATUS_DIBATALKAN,
            'cancellation_reason' => $data['cancellation_reason'],
            'cancelled_at' => now(),
            'refund_status' => $needsRefund ? 'diajukan' : 'tidak_ada',
        ]);

        $booking->load('area.cafe');
        AuditService::notify(
            $booking->area->cafe->owner_id,
            'Pembatalan Booking',
            "Booking \"{$booking->event_name}\" dibatalkan penyelenggara." . ($needsRefund ? ' Perlu proses refund manual sesuai kebijakan.' : ''),
            'warn',
            route('cafe.bookings')
        );

        AuditService::log($request->user(), 'booking.cancelled', Booking::class, $booking->id, "Penyelenggara membatalkan booking {$booking->booking_code}.");

        return back()->with('toast_success', $needsRefund
            ? 'Pembatalan diajukan. Pengelola cafe akan meninjau kebijakan refund manual.'
            : 'Booking berhasil dibatalkan.');
    }

    public function storeReview(Request $request, Booking $booking)
    {
        abort_unless($booking->organizer_id === $request->user()->id, 403);

        if (! in_array($booking->status, [Booking::STATUS_TERKONFIRMASI, Booking::STATUS_SELESAI], true)) {
            return back()->with('toast_error', 'Ulasan hanya dapat diberikan untuk booking yang telah terkonfirmasi atau selesai.');
        }

        if ($booking->review()->exists()) {
            return back()->with('toast_error', 'Anda sudah mengirimkan ulasan untuk booking ini.');
        }

        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'max:1000'],
        ]);

        Review::create([
            'booking_id' => $booking->id,
            'venue_area_id' => $booking->venue_area_id,
            'user_id' => $request->user()->id,
            'reviewer_name' => $request->user()->organization_name ?: $request->user()->name,
            'rating' => (int) $data['rating'],
            'comment' => $data['comment'],
            'is_visible' => true,
        ]);

        return back()->with('toast_success', 'Terima kasih! Ulasan Anda telah dipublikasikan.');
    }

    public function sendMessage(Request $request, VenueArea $area)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $user = $request->user();
        VenueMessage::create([
            'venue_area_id' => $area->id,
            'sender_id' => $user->id,
            'sender_name' => $user->organization_name ?: $user->name,
            'message' => $data['message'],
        ]);

        AuditService::notify(
            $area->cafe->owner_id,
            'Pesan Baru dari Penyelenggara',
            ($user->organization_name ?: $user->name) . " bertanya tentang {$area->name}: " . Str::limit($data['message'], 60),
            'info',
            route('cafe.messages')
        );

        return back()->with('toast_success', 'Pesan Anda terkirim ke pengelola cafe.');
    }

    public function templates()
    {
        $templates = ProposalTemplate::where('is_active', true)->latest()->get();
        return view('organizer.templates', compact('templates'));
    }

    public function downloadTemplate(ProposalTemplate $template)
    {
        abort_unless($template->is_active, 404);
        $filename = Str::slug($template->title) . '.txt';

        return response($template->content, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    public function storeReport(Request $request)
    {
        $data = $request->validate([
            'booking_id' => ['nullable', 'exists:bookings,id'],
            'subject' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:2000'],
        ]);

        $booking = ! empty($data['booking_id'])
            ? Booking::with('area')->where('id', $data['booking_id'])->where('organizer_id', $request->user()->id)->first()
            : null;

        PlatformReport::create([
            'reporter_id' => $request->user()->id,
            'booking_id' => $booking?->id,
            'cafe_id' => $booking?->area->cafe_id,
            'subject' => $data['subject'],
            'description' => $data['description'],
            'status' => 'baru',
        ]);

        foreach (User::where('role', User::ROLE_ADMIN)->pluck('id') as $adminId) {
            AuditService::notify($adminId, 'Laporan / Komplain Baru', $data['subject'], 'warn', route('admin.reports'));
        }

        return back()->with('toast_success', 'Laporan Anda telah dikirim ke Admin Platform.');
    }

    public function markNotificationsRead(Request $request)
    {
        $request->user()->appNotifications()->where('is_read', false)->update(['is_read' => true]);
        return back();
    }
}
