<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Region extends Model
{
    protected $guarded = [];

    public function fishers() { return $this->hasMany(Fisher::class); }
    public function buyers() { return $this->hasMany(Buyer::class); }
    public function priceReferences() { return $this->hasMany(PriceReference::class); }
}