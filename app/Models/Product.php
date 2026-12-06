<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];
    protected $casts = ['catch_date' => 'date'];

    public function fisher() { return $this->belongsTo(Fisher::class); }
    public function transactions() { return $this->hasMany(Transaction::class); }

    public function getStockStatusAttribute()
    {
        if ($this->stock_kg <= 0) return 'Habis';
        if ($this->stock_kg <= 20) return 'Stok tipis';
        return 'Tersedia';
    }
}
