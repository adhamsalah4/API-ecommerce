<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Product extends Model
{
    use HasFactory , Notifiable , HasFactory;
     protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
    ];
      public function orderdes(){
        return $this->hasMany(OrderItem::class);
    }
     public function orders(){
        return $this->hasMany(Order::class);
     }
}
