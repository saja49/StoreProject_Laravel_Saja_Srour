<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'quantity',
        'price',
        'category_id',
        'description',
    ];

    public function category(){
         return $this->belongsTo(Category::class);
     }

     public function user(){
    return $this->belongsTo(\App\Models\User::class);
     }
}
