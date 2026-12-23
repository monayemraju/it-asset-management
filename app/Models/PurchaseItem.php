<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseItem extends Model
{
    protected $fillable = [
        'vendor_id',
        'purchase_number',
        'purchase_date',
        'total_amount',
        'status',
        'notes',
    ];

    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }

    public function category()
    {
        return $this->belongsTo(AssetCategory::class);
    }

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

}
