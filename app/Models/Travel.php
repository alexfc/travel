<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Travel extends Model
{
    use HasFactory;

    public $table = 'travels';
    protected $fillable = [
        'name',
        'latitude',
        'longitude',
        'cost',
        'transport_convenience_rating',
        'safety_rating',
        'population_density_rating',
        'vegetation_rating',
        'user_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function culturalHeritageSites(): HasMany
    {
        return $this->hasMany(CulturalHeritageSite::class);
    }

    public function placesToVisit(): HasMany
    {
        return $this->hasMany(PlaceToVisit::class);
    }
}
