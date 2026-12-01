<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    public const TYPES = ['dp', 'pelunasan'];

    public const STATUSES = ['menunggu_verifikasi', 'diterima', 'ditolak'];

    protected $fillable = [
        'order_id', 'type', 'amount', 'proof_image', 'status', 'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function getProofUrlAttribute(): string
    {
        return asset('storage/'.$this->proof_image);
    }
}
