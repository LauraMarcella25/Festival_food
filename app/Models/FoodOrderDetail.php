<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FoodOrderDetail extends Model
{
    use HasFactory;

    protected $table = 'food_order_details';
    protected $primaryKey = 'detail_id';
    public $timestamps = false;

    protected $fillable = [
        'food_order_id',
        'menu_id',
        'quantity',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
        ];
    }

    // Relasi dengan food_order
    public function foodOrder()
    {
        return $this->belongsTo(FoodOrder::class, 'food_order_id', 'food_order_id');
    }

    // Relasi dengan menu
    public function menu()
    {
        return $this->belongsTo(Menu::class, 'menu_id', 'menu_id');
    }
}

