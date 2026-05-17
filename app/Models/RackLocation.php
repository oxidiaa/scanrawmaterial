<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RackLocation extends Model
{
    protected $fillable = [
        'rack_number',
        'warehouse_area',
        'material_type',
        'capacity',
        'barcode_rack',
        'description',
    ];

    public function stockImports()
    {
        return $this->hasMany(StockImport::class);
    }

    public function stockExports()
    {
        return $this->hasMany(StockExport::class);
    }

    public function arrivals()
    {
        return $this->hasMany(MaterialArrival::class);
    }

    public function usages()
    {
        return $this->hasMany(MaterialUsage::class);
    }
}
