<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'description',
        'price',
        'supplier_id',
    ];

    public function inventory()
    {
        return $this->hasOne(Inventory::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}
