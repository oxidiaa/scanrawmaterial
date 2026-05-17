<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaterialArrival extends Model
{
    protected $fillable = [
        'arrival_date',
        'document_number',
        'material_type',
        'raw_material_id',
        'supplier',
        'qty',
        'unit',
        'batch_number',
        'barcode_number',
        'rack_location_id',
        'description',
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
