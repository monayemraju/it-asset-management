<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceRecord extends Model
{
    protected $fillable = [
        'asset_id',
        'performed_by',
        'vendor_id',
        'maintenance_type',
        'description',
        'cost',
        'maintenance_date',
        'status',
    ];
}
