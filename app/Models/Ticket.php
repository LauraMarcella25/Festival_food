<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $table = 'tickets';
    protected $primaryKey = 'ticket_id';
    public $timestamps = false;

    protected $fillable = [
        'festival_id',
        'ticket_name',
        'price',
        'quota',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'quota' => 'integer',
        ];
    }

    // Relasi dengan festival
    public function festival()
    {
        return $this->belongsTo(Festival::class, 'festival_id', 'festival_id');
    }

    // Relasi dengan order_details
    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class, 'ticket_id', 'ticket_id');
    }
}

