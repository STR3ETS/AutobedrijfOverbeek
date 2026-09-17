<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class OccasionFoto extends Model
{
    protected $table = 'occasion_fotos';

    protected $fillable = ['occasion_id', 'upload_token', 'pad', 'thumb_pad', 'volgorde'];

    protected static function booted(): void
    {
        static::deleted(function (OccasionFoto $foto) {
            Storage::disk('public')->delete([$foto->pad, $foto->thumb_pad]);
        });
    }

    public function occasion(): BelongsTo
    {
        return $this->belongsTo(Occasion::class);
    }

    public function url(): string
    {
        return Storage::disk('public')->url($this->pad);
    }

    public function thumbUrl(): string
    {
        return Storage::disk('public')->url($this->thumb_pad);
    }
}
