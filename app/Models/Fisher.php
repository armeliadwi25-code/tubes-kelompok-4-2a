<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fisher extends Model
{
    protected $guarded = [];

    public function user() { return $this->belongsTo(User::class); }
    public function region() { return $this->belongsTo(Region::class); }
    public function products() { return $this->hasMany(Product::class); }
}
