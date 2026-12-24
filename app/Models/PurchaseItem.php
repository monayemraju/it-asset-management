<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseItem extends Model
{

    protected $fillable = [
        'purchase_id',
        'category_id',
        'asset_id',
        'item_name',
        'quantity',
        'unit_price',
        'subtotal',
    ];

    public function purchase()
    {
        return $this->belongsTo(Purchase::class, 'category_id');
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
