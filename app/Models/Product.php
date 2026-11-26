<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
            'product_name'   ,
            'brand'          ,
            'category_id'    ,
            'price'          ,
            'stock_quantity' ,
            'size'           ,
            'description'    ,
            'image'          ,
    ];
public function category(){
    return $this->belongsTo(Category::class);
}
}
