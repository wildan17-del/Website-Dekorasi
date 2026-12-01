<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    public const STATUSES = [
        'menunggu', 'dikonfirmasi', 'dp_dibayar', 'lunas', 'selesai', 'batal',
    ];

    /** Status yang mengunci tanggal acara. */
    public const LOCKING_STATUSES = ['dikonfirmasi', 'dp_dibayar', 'lunas'];

    protected $fillable = [
        'order_code', 'user_id', 'decoration_id', 'event_date', 'event_location',
        'notes', 'total_price', 'dp_amount', 'status', 'admin_note',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'total_price' => 'decimal:2',
            'dp_amount' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function decoration(): BelongsTo
    {
        return $this->belongsTo(Decoration::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Cek ketersediaan tanggal: bebas dari blokir admin dan belum dipakai
     * pesanan lain yang berstatus mengunci jadwal.
     */
    public static function isDateAvailable(string $date, ?int $ignoreOrderId = null): bool
    {
        $blocked = BlockedDate::whereDate('date', $date)->exists();

        if ($blocked) {
            return false;
        }

        $booked = self::whereDate('event_date', $date)
            ->whereIn('status', self::LOCKING_STATUSES)
            ->when($ignoreOrderId, fn (Builder $q) => $q->whereKeyNot($ignoreOrderId))
            ->exists();

        return ! $booked;
    }

    /** Total yang sudah dibayar (pembayaran diterima). */
    public function getTotalPaidAttribute(): float
    {
        return (float) $this->payments()
            ->where('status', 'diterima')
            ->sum('amount');
    }

    public function getSisaAttribute(): float
    {
        return max(0, (float) $this->total_price - $this->total_paid);
    }

    /** DP yang sudah diterima untuk pesanan ini. */
    public function getDpPaidAttribute(): bool
    {
        return $this->payments()
            ->where('type', 'dp')
            ->where('status', 'diterima')
            ->exists();
    }

    public function lunasPaid(): bool
    {
        return $this->total_paid >= (float) $this->total_price;
    }

    public static function generateOrderCode(): string
    {
        $prefix = 'ORD-'.now()->format('Ymd').'-';
        $last = self::where('order_code', 'like', $prefix.'%')
            ->orderByDesc('order_code')
            ->value('order_code');

        $next = $last ? ((int) substr($last, -3)) + 1 : 1;

        return $prefix.str_pad((string) $next, 3, '0', STR_PAD_LEFT);
    }
}
