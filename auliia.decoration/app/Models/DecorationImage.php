<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DecorationImage extends Model
{
    protected $fillable = ['decoration_id', 'image'];

    public function decoration(): BelongsTo
    {
        return $this->belongsTo(Decoration::class);
    }

    public function getUrlAttribute(): string
    {
        return asset('storage/'.$this->image);
    }
}
