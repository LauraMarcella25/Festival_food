<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BoothMap extends Model
{
    use HasFactory;

    protected $table = 'booth_maps';
    protected $primaryKey = 'map_id';

    protected $fillable = [
        'festival_id',
        'image_url',
    ];

    // Relasi dengan festival
    public function festival()
    {
        return $this->belongsTo(Festival::class, 'festival_id', 'festival_id');
    }
}

