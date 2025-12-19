<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    use HasFactory;

    protected $table = 'tenants';
    protected $primaryKey = 'tenant_id';
    public $timestamps = false;

    protected $fillable = [
        'festival_id',
        'tenant_name',
        'description',
        'booth_number',
    ];

    // Relasi dengan festival
    public function festival()
    {
        return $this->belongsTo(Festival::class, 'festival_id', 'festival_id');
    }

    // Relasi dengan menus
    public function menus()
    {
        return $this->hasMany(Menu::class, 'tenant_id', 'tenant_id');
    }
}

