<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable=[
        'name',
        'price',
        'discription'
    ];
    // protected $table="products";
    // protected $primaryKey = 'product_id';
    

    

}
