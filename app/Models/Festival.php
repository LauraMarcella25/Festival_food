<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Festival extends Model
{
    use HasFactory;

    protected $table = 'festivals';
    protected $primaryKey = 'festival_id';
    public $timestamps = false;

    protected $fillable = [
        'title',
        'description',
        'location',
        'start_date',
        'end_date',
        'is_free',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_free' => 'boolean',
        ];
    }

    // Relasi dengan tickets
    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'festival_id', 'festival_id');
    }

    // Relasi dengan orders
    public function orders()
    {
        return $this->hasMany(Order::class, 'festival_id', 'festival_id');
    }

    // Relasi dengan tenants
    public function tenants()
    {
        return $this->hasMany(Tenant::class, 'festival_id', 'festival_id');
    }

    // Relasi dengan food_orders
    public function foodOrders()
    {
        return $this->hasMany(FoodOrder::class, 'festival_id', 'festival_id');
    }

    // Relasi dengan booth_maps
    public function boothMaps()
    {
        return $this->hasMany(BoothMap::class, 'festival_id', 'festival_id');
    }
}

