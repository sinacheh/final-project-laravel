<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopAddres extends Model
{
    protected $table = 'shopaddres'; 
    protected $fillable = ['shop_name', 'address', 'phone'];
}
