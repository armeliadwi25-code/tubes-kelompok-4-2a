<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buyer extends Model
{
    protected $guarded = [];

    public function region() { return $this->belongsTo(Region::class); }
    public function transactions() { return $this->hasMany(Transaction::class); }
}