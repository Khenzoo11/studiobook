<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudioType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
    ];

    // Satu kategori memiliki banyak studio
    public function studios(): HasMany
    {
        return $this->hasMany(Studio::class);
    }
}
