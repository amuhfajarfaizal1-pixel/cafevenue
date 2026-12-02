<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    public const STATUS_MENUNGGU = 'menunggu_persetujuan';
    public const STATUS_DISETUJUI = 'disetujui_menunggu_dp';
    public const STATUS_TERKONFIRMASI = 'terkonfirmasi';
    public const STATUS_DITOLAK = 'ditolak';
    public const STATUS_DIBATALKAN = 'dibatalkan';
    public const STATUS_SELESAI = 'selesai';

    public const PAY_BELUM_BAYAR = 'belum_bayar';
    public const PAY_MENUNGGU_VERIFIKASI = 'menunggu_verifikasi';
    public const PAY_TIDAK_VALID = 'bukti_tidak_valid';
    public const PAY_TERVERIFIKASI = 'dp_terverifikasi';

    public const HOLD_STATUSES = [
        self::STATUS_DISETUJUI,
        self::STATUS_TERKONFIRMASI,
    ];

    protected $fillable = [
        'booking_code',
        'venue_area_id',
        'organizer_id',
        'organizer_name',
        'event_name',
        'event_type',
        'event_date',
        'start_time',
        'end_time',
        'estimated_participants',
        'needed_facilities',
        'notes',
        'total_amount',
        'dp_amount',
        'dp_deadline',
        'status',
        'payment_status',
        'rejection_reason',
        'cancellation_reason',
        'cancelled_at',
        'refund_status',
        'refund_amount',
        'refund_note',
        'refund_proof_path',
        'refunded_at',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'dp_deadline' => 'datetime',
            'cancelled_at' => 'datetime',
            'refunded_at' => 'datetime',
        ];
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(VenueArea::class, 'venue_area_id');
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(BookingPayment::class, 'booking_id')->latest();
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(BookingPayment::class, 'booking_id')->latestOfMany();
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class, 'booking_id');
    }

    public function statusBadge(): array
    {
        return match ($this->status) {
            self::STATUS_MENUNGGU => ['Menunggu Persetujuan', 'warn'],
            self::STATUS_DISETUJUI => ['Disetujui / Menunggu DP', 'info'],
            self::STATUS_TERKONFIRMASI => ['Booking Terkonfirmasi', 'ok'],
            self::STATUS_DITOLAK => ['Ditolak', 'bad'],
            self::STATUS_DIBATALKAN => ['Dibatalkan', 'mute'],
            self::STATUS_SELESAI => ['Selesai', 'ok'],
            default => [$this->status, 'mute'],
        };
    }

    public function paymentBadge(): array
    {
        return match ($this->payment_status) {
            self::PAY_MENUNGGU_VERIFIKASI => ['Menunggu Verifikasi', 'info'],
            self::PAY_TIDAK_VALID => ['Bukti Pembayaran Tidak Valid', 'bad'],
            self::PAY_TERVERIFIKASI => ['DP Terverifikasi', 'ok'],
            default => ['Belum Bayar', 'warn'],
        };
    }

    public function refundBadge(): array
    {
        return match ($this->refund_status) {
            'diajukan' => ['Refund Diajukan', 'warn'],
            'diproses' => ['Refund Diproses', 'info'],
            'selesai' => ['Refund Selesai', 'ok'],
            'ditolak' => ['Tidak Memenuhi Syarat Refund', 'bad'],
            default => ['Tanpa Refund', 'mute'],
        };
    }

    public function progressStep(): int
    {
        if ($this->status === self::STATUS_MENUNGGU) {
            return 1;
        }
        if ($this->status === self::STATUS_DISETUJUI && $this->payment_status !== self::PAY_MENUNGGU_VERIFIKASI) {
            return 2;
        }
        if ($this->status === self::STATUS_DISETUJUI && $this->payment_status === self::PAY_MENUNGGU_VERIFIKASI) {
            return 3;
        }
        if (in_array($this->status, [self::STATUS_TERKONFIRMASI, self::STATUS_SELESAI], true)) {
            return 4;
        }
        return 0;
    }
}
