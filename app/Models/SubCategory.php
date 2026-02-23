<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class SubCategory extends Model
{
    use HasFactory;
    public function mainCategory(){
        return $this->belongsTo(MainCategory::class);
    }

    public function product(){
        return $this->hasMany(Product::class);
    }
}
