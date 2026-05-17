<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaterialUsage extends Model
{
    protected $fillable = [
        'usage_date',
        'raw_material_id',
        'material_type',
        'qty',
        'unit',
        'production_line',
        'pic_name',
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
