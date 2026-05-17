<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockImport extends Model
{
    // Removing protected $table = 'stock_import'; to use Laravel's default plural 'stock_imports'
    
    protected $fillable = [
        'raw_material_id',
        'supplier',
        'qty',
        'rack_location_id',
        'last_arrival_date',
        'status',
    ];

    public function rawMaterial()
    {
        return $this->belongsTo(RawMaterial::class, 'raw_material_id');
    }

    public function rackLocation()
    {
        return $this->belongsTo(RackLocation::class, 'rack_location_id');
    }
}
