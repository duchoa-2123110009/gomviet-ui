<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Workshop extends Model
{
    protected $fillable = [
        'title',
        'description',
        'start_time',
        'end_time',
        'capacity',
        'price',
        'max_people',
        'current_people',
        'location',
    ];

    public function bookings() {
        return $this->hasMany(Booking::class);
    }

    public function inventoryLogs() {
        return $this->hasMany(InventoryLog::class);
    }
}
