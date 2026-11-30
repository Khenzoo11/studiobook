<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Studio extends Model
{
    use HasFactory;

    protected $fillable = [
        'studio_type_id',
        'name',
        'description',
        'hourly_rate',
        'capacity',
        'image',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'hourly_rate' => 'decimal:2',
            'capacity' => 'integer',
        ];
    }

    // Studio dimiliki oleh satu kategori
    public function studioType(): BelongsTo
    {
        return $this->belongsTo(StudioType::class);
    }

    // Satu studio dapat memiliki banyak booking
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
