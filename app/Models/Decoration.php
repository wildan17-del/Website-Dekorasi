<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Decoration extends Model
{
    /**
     * Jenis layanan yang didukung Auliia Decoration.
     */
    public const CATEGORIES = ['pernikahan', 'lamaran', 'wisuda'];

    protected $fillable = [
        'vendor_id', 'name', 'theme', 'category', 'description', 'price', 'image', 'is_popular',
    ];

    protected $casts = [
        'is_popular' => 'boolean',
        'price' => 'decimal:0',
    ];

    /**
     * Label tampilan untuk tiap kategori layanan.
     *
     * @return array<string, string>
     */
    public static function categoryLabels(): array
    {
        return [
            'pernikahan' => 'Pernikahan',
            'lamaran' => 'Lamaran',
            'wisuda' => 'Wisuda',
        ];
    }

    public function categoryLabel(): string
    {
        return self::categoryLabels()[$this->category] ?? ucfirst((string) $this->category);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    /**
     * URL foto dekorasi: hasil upload, URL eksternal, atau gambar tema default.
     */
    public function imageUrl(): string
    {
        if (! $this->image) {
            return asset('images/dekor-'.$this->theme.'.svg');
        }

        if (Str::startsWith($this->image, ['http://', 'https://'])) {
            return $this->image;
        }

        if (Str::startsWith($this->image, 'images/')) {
            return asset($this->image);
        }

        return Storage::disk('public')->url($this->image);
    }
}
