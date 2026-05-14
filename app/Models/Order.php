<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // ⚠️ Nếu bảng của bạn tên là `order`, giữ nguyên dòng này.
    // Nếu bảng thật là `orders`, nên sửa lại cho đúng.
    protected $table = 'order';

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'address',
        'payment_method',
        'shipping_method',
        'note',
        'total_amount',
    ];

    public function details()
    {
        return $this->hasMany(OrderDetail::class, 'order_id', 'id');
    }
    // App\Models\Order.php
public function user()
{
    return $this->belongsTo(User::class, 'user_id', 'id');
}

}
