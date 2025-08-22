<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'product_list';
    protected $fillable = ['name', 'age'];   
}
