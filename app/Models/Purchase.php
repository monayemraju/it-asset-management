<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
    {
        protected $fillable = [
        'vendor_id',
        'purchase_number',
        'purchase_date',
        'total_amount',
        'status',
        'notes',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function items()
    {
        return $this->hasMany(PurchaseItem::class);
    }
}
