<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RawMaterial extends Model
{
    protected $fillable = [
        'code',
        'name',
        'type',
        'unit',
        'supplier',
        'barcode',
        'min_stock',
    ];

    public function arrivals()
    {
        return $this->hasMany(MaterialArrival::class);
    }

    public function usages()
    {
        return $this->hasMany(MaterialUsage::class);
    }

    public function stockImport()
    {
        return $this->hasOne(StockImport::class);
    }

    public function stockExport()
    {
        return $this->hasOne(StockExport::class);
    }
}
