<?php

namespace App\Services;

use App\Models\AreaBlock;
use App\Models\Booking;
use App\Models\User;
use App\Models\VenueArea;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingService
{
    /**
     * Lepaskan hold sementara yang melewati tenggat DP tanpa bukti pembayaran.
     */
    public function releaseExpiredHolds(): int
    {
        $expiredIds = Booking::query()
            ->where('status', Booking::STATUS_DISETUJUI)
            ->whereIn('payment_status', [Booking::PAY_BELUM_BAYAR, Booking::PAY_TIDAK_VALID])
            ->whereNotNull('dp_deadline')
            ->where('dp_deadline', '<=', now())
            ->pluck('id');

        $released = 0;

        foreach ($expiredIds as $bookingId) {
            $didRelease = DB::transaction(function () use ($bookingId) {
                $booking = Booking::query()->lockForUpdate()->find($bookingId);

                if (! $booking
                    || $booking->status !== Booking::STATUS_DISETUJUI
                    || ! in_array($booking->payment_status, [Booking::PAY_BELUM_BAYAR, Booking::PAY_TIDAK_VALID], true)
                    || ! $booking->dp_deadline
                    || $booking->dp_deadline->isFuture()) {
                    return false;
                }

                $booking->update([
                    'status' => Booking::STATUS_DIBATALKAN,
                    'cancellation_reason' => 'Otomatis dibatalkan karena melewati tenggat pembayaran DP tanpa bukti pembayaran yang valid.',
                    'cancelled_at' => now(),
                ]);

                AuditService::notify(
                    $booking->organizer_id,
                    'Batas DP Terlewati',
                    "Booking {$booking->event_name} ({$booking->booking_code}) dibatalkan otomatis karena melewati batas waktu DP.",
                    'warn',
                    route('organizer.bookings')
                );

                return true;
            });

            $released += $didRelease ? 1 : 0;
        }

        return $released;
    }

    /**
     * Cek konflik tanggal & rentang jam pada area tertentu (FR-S01, FR-S02, BR-03, BR-05).
     */
    public function hasConflict(
        int $areaId,
        string $date,
        string $startTime,
        string $endTime,
        ?int $ignoreBookingId = null
    ): bool {
        $normStart = substr($startTime, 0, 5);
        $normEnd = substr($endTime, 0, 5);

        $blocked = AreaBlock::query()
            ->where('venue_area_id', $areaId)
            ->whereDate('blocked_date', $date)
            ->get()
            ->contains(function (AreaBlock $block) use ($normStart, $normEnd) {
                if (! $block->start_time || ! $block->end_time) {
                    return true;
                }
                $bStart = substr($block->start_time, 0, 5);
                $bEnd = substr($block->end_time, 0, 5);
                return $bStart < $normEnd && $bEnd > $normStart;
            });

        if ($blocked) {
            return true;
        }

        return Booking::query()
            ->where('venue_area_id', $areaId)
            ->whereDate('event_date', $date)
            ->whereIn('status', Booking::HOLD_STATUSES)
            ->when($ignoreBookingId, fn ($q) => $q->where('id', '!=', $ignoreBookingId))
            ->get()
            ->contains(function (Booking $existing) use ($normStart, $normEnd) {
                $eStart = substr($existing->start_time, 0, 5);
                $eEnd = substr($existing->end_time, 0, 5);
                return $eStart < $normEnd && $eEnd > $normStart;
            });
    }

    public function isDateBusy(int $areaId, string $date): bool
    {
        $hasBlock = AreaBlock::query()
            ->where('venue_area_id', $areaId)
            ->whereDate('blocked_date', $date)
            ->exists();

        if ($hasBlock) {
            return true;
        }

        return Booking::query()
            ->where('venue_area_id', $areaId)
            ->whereDate('event_date', $date)
            ->whereIn('status', Booking::HOLD_STATUSES)
            ->exists();
    }

    public function getMonthCalendar(VenueArea $area, int $year, int $month): array
    {
        $first = Carbon::createFromDate($year, $month, 1)->startOfDay();
        $daysInMonth = $first->daysInMonth;
        $leadingEmpty = ($first->dayOfWeekIso - 1);

        $startIso = $first->toDateString();
        $endIso = $first->copy()->endOfMonth()->toDateString();

        $blockedDates = $area->blocks()
            ->whereBetween('blocked_date', [$startIso, $endIso])
            ->get()
            ->mapWithKeys(fn (AreaBlock $b) => [$b->blocked_date->toDateString() => $b->reason ?: 'Ditutup pengelola'])
            ->all();

        $bookedDates = $area->bookings()
            ->whereBetween('event_date', [$startIso, $endIso])
            ->whereIn('status', Booking::HOLD_STATUSES)
            ->get()
            ->groupBy(fn (Booking $b) => $b->event_date->toDateString());

        $today = now()->toDateString();
        $days = [];

        for ($d = 1; $d <= $daysInMonth; $d++) {
            $date = Carbon::createFromDate($year, $month, $d)->toDateString();
            $isPast = $date < $today;
            $isBlocked = array_key_exists($date, $blockedDates);
            $dayBookings = $bookedDates->get($date, collect());
            $isBooked = $dayBookings->isNotEmpty();

            $days[] = [
                'day' => $d,
                'date' => $date,
                'is_past' => $isPast,
                'is_blocked' => $isBlocked,
                'block_reason' => $blockedDates[$date] ?? null,
                'is_booked' => $isBooked,
                'bookings' => $dayBookings,
                'state' => $isPast ? 'past' : (($isBlocked || $isBooked) ? 'busy' : 'free'),
            ];
        }

        return [
            'year' => $year,
            'month' => $month,
            'month_label' => $first->translatedFormat('F Y'),
            'leading_empty' => $leadingEmpty,
            'days' => $days,
        ];
    }

    public function createBooking(User $organizer, VenueArea $area, array $data): Booking
    {
        $this->releaseExpiredHolds();

        return DB::transaction(function () use ($organizer, $area, $data) {
            // Serialize booking attempts per area. The conflict check must happen
            // after acquiring this lock, otherwise concurrent requests can both pass it.
            $lockedArea = VenueArea::query()
                ->whereKey($area->id)
                ->lockForUpdate()
                ->firstOrFail();
            $lockedArea->load('cafe');

            if (! $lockedArea->is_active || ! $lockedArea->cafe->is_active || $lockedArea->cafe->verification_status !== 'verified') {
                throw ValidationException::withMessages([
                    'venue_area_id' => 'Area venue tidak tersedia atau cafe belum terverifikasi.',
                ]);
            }

            if ((int) $data['estimated_participants'] > $lockedArea->capacity) {
                throw ValidationException::withMessages([
                    'estimated_participants' => "Estimasi peserta melebihi kapasitas maksimal ({$lockedArea->capacity} orang).",
                ]);
            }

            if ($this->hasConflict($lockedArea->id, $data['event_date'], $data['start_time'], $data['end_time'])) {
                throw ValidationException::withMessages([
                    'event_date' => 'Tanggal dan jam tersebut sudah terisi atau diblokir pengelola cafe.',
                ]);
            }

            $code = 'CV-' . now()->format('Ym') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
            $total = $lockedArea->base_price;
            $dp = $lockedArea->dpAmount();

            $booking = Booking::create([
                'booking_code' => $code,
                'venue_area_id' => $lockedArea->id,
                'organizer_id' => $organizer->id,
                'organizer_name' => $organizer->organization_name ?: $organizer->name,
                'event_name' => $data['event_name'],
                'event_type' => $data['event_type'],
                'event_date' => $data['event_date'],
                'start_time' => $data['start_time'],
                'end_time' => $data['end_time'],
                'estimated_participants' => (int) $data['estimated_participants'],
                'needed_facilities' => $data['needed_facilities'] ?? null,
                'notes' => $data['notes'] ?? null,
                'total_amount' => $total,
                'dp_amount' => $dp,
                'status' => Booking::STATUS_MENUNGGU,
                'payment_status' => Booking::PAY_BELUM_BAYAR,
            ]);

            AuditService::notify(
                $lockedArea->cafe->owner_id,
                'Permintaan Booking Baru',
                "\"{$booking->event_name}\" oleh {$booking->organizer_name} untuk {$lockedArea->name} ({$booking->event_date->format('d M Y')}).",
                'info',
                route('cafe.bookings')
            );

            AuditService::log(
                $organizer,
                'booking.created',
                Booking::class,
                $booking->id,
                "Pengajuan booking {$booking->booking_code} ({$booking->event_name}) di {$lockedArea->cafe->name} - {$lockedArea->name}."
            );

            return $booking;
        }, 3);
    }

    public function approveBooking(User $owner, Booking $booking, ?int $dpAmount = null, ?int $deadlineHours = null): Booking
    {
        $this->releaseExpiredHolds();

        return DB::transaction(function () use ($owner, $booking, $dpAmount, $deadlineHours) {
            $area = VenueArea::query()->whereKey($booking->venue_area_id)->lockForUpdate()->firstOrFail();
            $lockedBooking = Booking::query()->lockForUpdate()->findOrFail($booking->id);

            if ($lockedBooking->status !== Booking::STATUS_MENUNGGU) {
                throw ValidationException::withMessages(['status' => 'Hanya booking berstatus Menunggu Persetujuan yang dapat disetujui.']);
            }

            if ($this->hasConflict(
                $area->id,
                $lockedBooking->event_date->toDateString(),
                $lockedBooking->start_time,
                $lockedBooking->end_time,
                $lockedBooking->id
            )) {
                throw ValidationException::withMessages([
                    'status' => 'Slot waktu sudah ditahan atau terkonfirmasi untuk acara lain. Tidak dapat menyetujui.',
                ]);
            }

            $hours = $deadlineHours ?? $area->dp_deadline_hours ?? 48;
            $dp = $dpAmount ?? $lockedBooking->dp_amount;

            $lockedBooking->update([
                'status' => Booking::STATUS_DISETUJUI,
                'dp_amount' => $dp,
                'dp_deadline' => now()->addHours($hours),
                'rejection_reason' => null,
            ]);
            $lockedBooking->refresh();

            AuditService::notify(
                $lockedBooking->organizer_id,
                'Booking Disetujui — Silakan Bayar DP',
                "Booking \"{$lockedBooking->event_name}\" disetujui. Transfer DP Rp" . number_format($dp, 0, ',', '.') . ' sebelum ' . $lockedBooking->dp_deadline->format('d M Y H:i') . '.',
                'info',
                route('organizer.bookings')
            );

            AuditService::log(
                $owner,
                'booking.approved',
                Booking::class,
                $lockedBooking->id,
                "Pengelola menyetujui booking {$lockedBooking->booking_code} dan menahan slot sementara."
            );

            return $lockedBooking;
        }, 3);
    }

    public function rejectBooking(User $owner, Booking $booking, string $reason): Booking
    {
        if (! in_array($booking->status, [Booking::STATUS_MENUNGGU, Booking::STATUS_DISETUJUI], true)) {
            throw ValidationException::withMessages(['status' => 'Booking tidak dalam status yang dapat ditolak.']);
        }

        $booking->update([
            'status' => Booking::STATUS_DITOLAK,
            'rejection_reason' => $reason,
        ]);

        AuditService::notify(
            $booking->organizer_id,
            'Booking Ditolak',
            "Permintaan \"{$booking->event_name}\" ditolak oleh cafe. Alasan: {$reason}",
            'bad',
            route('organizer.bookings')
        );

        AuditService::log(
            $owner,
            'booking.rejected',
            Booking::class,
            $booking->id,
            "Pengelola menolak booking {$booking->booking_code}. Alasan: {$reason}"
        );

        return $booking;
    }
}
