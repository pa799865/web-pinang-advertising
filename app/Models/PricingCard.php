<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PricingCard extends Model
{
    protected $fillable = [
        'title',
        'price',
    ];

    public function pricingLists()
    {
        return $this->hasMany(PricingList::class);
    }
}
