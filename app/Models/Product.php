<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory; // هذا السطر


class Product extends Model
{
    use HasFactory;
    public function subCategory(){
        return $this->belongsTo(SubCategory::class);
    }

    public function stock(){
        return $this->belongsTo(Stock::class);
    }

    public function prices(){
        return $this->hasMany(Price::class);
    }

    public function orders(){
        return $this->belongsToMany(Order::class,'order_product');
    }
}
