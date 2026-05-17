<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClusteringResult extends Model
{
    protected $fillable = [
        'raw_material_id',
        'total_usage',
        'usage_frequency',
        'average_monthly_usage',
        'days_since_last_usage',
        'cluster',
        'cluster_name',
        'recommendation',
        'period_start',
        'period_end',
    ];

    public function rawMaterial()
    {
        return $this->belongsTo(RawMaterial::class, 'raw_material_id');
    }
}
