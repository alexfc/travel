<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CulturalHeritageSite extends Model
{
    use HasFactory;

    protected $fillable = [
        'travel_id',
        'name',
        'description',
    ];

    public function travel()
    {
        return $this->belongsTo(Travel::class);
    }
}
