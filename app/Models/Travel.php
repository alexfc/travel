<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Travel extends Model
{
    use HasFactory;

    public $table = 'travels';
    protected $fillable = [
        'latitude',
        'longitude',
        'cost',
        'transport_convenience_rating',
        'safety_rating',
        'population_density_rating',
        'vegetation_rating',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function culturalHeritageSites()
    {
        return $this->hasMany(CulturalHeritageSite::class);
    }

    public function placesToVisit()
    {
        return $this->hasMany(PlaceToVisit::class);
    }
}
