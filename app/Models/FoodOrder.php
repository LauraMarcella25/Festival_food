<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FoodOrder extends Model
{
    use HasFactory;

    protected $table = 'food_orders';
    protected $primaryKey = 'food_order_id';
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'festival_id',
        'total_price',
        'status',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'total_price' => 'decimal:2',
            'created_at' => 'datetime',
        ];
    }

    // Relasi dengan user
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    // Relasi dengan festival
    public function festival()
    {
        return $this->belongsTo(Festival::class, 'festival_id', 'festival_id');
    }

    // Relasi dengan food_order_details
    public function foodOrderDetails()
    {
        return $this->hasMany(FoodOrderDetail::class, 'food_order_id', 'food_order_id');
    }
}

