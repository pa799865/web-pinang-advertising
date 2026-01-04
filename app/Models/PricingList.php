<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PricingList extends Model
{
    protected $fillable = [
        'list_item',
    ];

    public function pricingCard()
    {
        return $this->belongsTo(PricingCard::class);
    }
}
