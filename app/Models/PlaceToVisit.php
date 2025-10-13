<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlaceToVisit extends Model
{
    use HasFactory;

    public $table = 'places_to_visit';

    protected $fillable = [
        'travel_id',
        'name',
        'description',
    ];

    public function travel(): BelongsTo
    {
        return $this->belongsTo(Travel::class);
    }
}
