<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Order extends Model
{
    use HasFactory, Notifiable , HasFactory;
     protected $fillable = [
        'user_id',
        'product_id',
        'total',
        'status',
    ];
       public function user(){
    return $this->belongsTo(User::class);
}
     public function product(){
    return $this->belongsTo(Product::class);
}
public function orderdes(){
    return $this->hasMany(OrderItem::class);
}
}
